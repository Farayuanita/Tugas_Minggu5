@extends('layouts.admin')

@section('title', 'Manajemen Diskon')
@section('header_title', 'Manajemen Diskon')

@section('content')

<style>
    .select-input {
        padding: 0.5rem 1rem;
        border-radius: 10px;
        border: 1px solid var(--secondary);
        outline: none;
        margin-right: 1rem;
        background: white;
    }
    .filter-label {
        font-weight: 600;
        margin-right: 0.5rem;
        color: var(--primary);
    }
</style>

<div class="card">
    <div class="action-bar" style="justify-content: flex-start; align-items: center; flex-wrap: wrap; gap: 10px;">
        <span class="filter-label">Status:</span>
        <select id="filter-status-diskon" class="select-input" onchange="loadData()">
            <option value="semua">Semua Status</option>
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
        </select>

        <span class="filter-label">Jenis:</span>
        <select id="filter-jenis-diskon" class="select-input" onchange="loadData()">
            <option value="semua_jenis">Semua Jenis</option>
            <option value="semua_produk">Semua Produk</option>
            <option value="produk_spesifik">Produk Spesifik</option>
        </select>

        <button class="btn btn-primary" style="margin-left: auto" onclick="openModal('addDiscountModal')">
            <i class="fas fa-plus"></i> Buat Diskon Baru
        </button>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Nama Diskon</th>
                <th>Periode</th>
                <th>Nilai Diskon</th>
                <th>Jenis</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="diskonTableBody">
            
        </tbody>
    </table>
</div>

<!-- Modal: Buat Diskon Baru -->
<div class="modal-overlay" id="addDiscountModalOverlay"></div>
<div class="modal" id="addDiscountModal">
    <div class="modal-header">
        <h3>Buat Diskon Baru</h3>
        <button class="btn" onclick="closeModal('addDiscountModal')">&times;</button>
    </div>
    <form id="addDiscountForm">
        @csrf
        <div class="form-group">
            <label>Nama Diskon</label>
            <input type="text" name="name" placeholder="Contoh: Promo Ramadhan" required />
        </div>

        <div class="form-group">
            <label>Nilai Diskon (%)</label>
            <input type="number" name="percentage" placeholder="10" min="1" max="100" required />
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="start_date" required />
            </div>
            <div class="form-group">
                <label>Jam Mulai</label>
                <input type="time" name="start_time" value="00:00" required />
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="end_date" required />
            </div>
            <div class="form-group">
                <label>Jam Selesai</label>
                <input type="time" name="end_time" value="23:59" required />
            </div>
        </div>

        <div class="form-group">
            <label>Jenis Target</label>
            <div style="display:flex; gap: 20px;">
                <label style="font-weight: 400;">
                    <input type="radio" name="target_type" value="semua_produk" checked onclick="toggleProductSearch(false)" /> Semua Produk
                </label>
                <label style="font-weight: 400;">
                    <input type="radio" name="target_type" value="produk_spesifik" onclick="toggleProductSearch(true)" /> Produk Spesifik
                </label>
            </div>
        </div>

        <!-- Bagian pencarian produk -->
        <div id="produkSearchContainer" style="display: none; border-top: 1px solid #eee; padding-top: 1rem;">
            <div class="form-group">
                <label>Cari Nama/Barcode Produk</label>
                <input type="text" id="searchProdukInput" placeholder="Ketik minimal 2 karakter..." onkeyup="searchProducts(this.value)" />
                <div id="searchResults" style="background: white; border: 1px solid #ddd; border-radius: 8px; max-height: 200px; overflow-y: auto; display: none; margin-top: 5px; position: absolute; width: calc(100% - 4rem); z-index: 10;"></div>
            </div>

            <div class="form-group">
                <label>Daftar Produk Terpilih</label>
                <table style="font-size: 0.85rem;">
                    <thead><tr><th>Barcode</th><th>Nama</th><th style="width: 50px;">Hapus</th></tr></thead>
                    <tbody id="selectedProductsBody"></tbody>
                </table>
            </div>
        </div>

        <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
            <button type="button" class="btn btn-secondary" onclick="closeModal('addDiscountModal')">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Diskon</button>
        </div>
    </form>
</div>

<!-- Modal: Edit Diskon -->
<div class="modal-overlay" id="editDiscountModalOverlay"></div>
<div class="modal" id="editDiscountModal">
    <div class="modal-header">
        <h3>Edit Data Diskon</h3>
        <button class="btn" onclick="closeModal('editDiscountModal')">&times;</button>
    </div>
    <form id="editDiscountForm">
        @csrf
        <input type="hidden" id="edit_id">
        <div class="form-group">
            <label>Nama Diskon</label>
            <input type="text" name="name" id="edit_name" required />
        </div>

        <div class="form-group">
            <label>Nilai Diskon (%)</label>
            <input type="number" name="percentage" id="edit_percentage" min="1" max="100" required />
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="start_date" id="edit_start_date" required />
            </div>
            <div class="form-group">
                <label>Jam Mulai</label>
                <input type="time" name="start_time" id="edit_start_time" required />
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="end_date" id="edit_end_date" required />
            </div>
            <div class="form-group">
                <label>Jam Selesai</label>
                <input type="time" name="end_time" id="edit_end_time" required />
            </div>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" id="edit_status">
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jenis Target</label>
            <div style="display:flex; gap: 20px;">
                <label style="font-weight: 400;">
                    <input type="radio" name="target_type" id="edit_target_semua" value="semua_produk" onclick="toggleEditProductSearch(false)" /> Semua Produk
                </label>
                <label style="font-weight: 400;">
                    <input type="radio" name="target_type" id="edit_target_spesifik" value="produk_spesifik" onclick="toggleEditProductSearch(true)" /> Produk Spesifik
                </label>
            </div>
        </div>

        <!-- Pencarian produk untuk Edit -->
        <div id="editProdukSearchContainer" style="display: none; border-top: 1px solid #eee; padding-top: 1rem;">
            <div class="form-group">
                <label>Tambah Produk</label>
                <input type="text" placeholder="Cari nama/barcode..." onkeyup="searchProducts(this.value, 'edit')" />
                <div id="editSearchResults" style="background: white; border: 1px solid #ddd; border-radius: 8px; max-height: 200px; overflow-y: auto; display: none; margin-top: 5px; position: absolute; width: calc(100% - 4rem); z-index: 10;"></div>
            </div>
            <div class="form-group">
                <label>Produk Terpilih</label>
                <table>
                    <thead><tr><th>Barcode</th><th>Nama</th><th style="width: 50px;">Hapus</th></tr></thead>
                    <tbody id="editSelectedProductsBody"></tbody>
                </table>
            </div>
        </div>

        <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
            <button type="button" class="btn btn-secondary" onclick="closeModal('editDiscountModal')">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Laporan</button>
        </div>
    </form>
</div>

<!-- Modal: Detail Diskon -->
<div class="modal-overlay" id="detailDiskonModalOverlay"></div>
<div class="modal" id="detailDiskonModal">
    <div class="modal-header">
        <h3>Detail Diskon</h3>
        <button class="btn" onclick="closeModal('detailDiskonModal')">&times;</button>
    </div>
    <div style="background: var(--light); padding: 1.25rem; border-radius: 12px; margin-bottom: 1.5rem;">
        <p><strong>Nama:</strong> <span id="detail_name"></span></p>
        <p><strong>Periode:</strong> <span id="detail_period"></span></p>
        <p><strong>Nilai:</strong> <span id="detail_value"></span>%</p>
        <p><strong>Status:</strong> <span id="detail_status"></span></p>
    </div>
    <h4 style="margin-bottom: 10px; color: var(--primary);">Daftar Produk Terkait:</h4>
    <div style="max-height: 250px; overflow-y: auto;">
        <table id="detail_products_table">
            <thead><tr><th>Barcode</th><th>Nama Produk</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let selectedProducts = [];

    document.addEventListener('DOMContentLoaded', () => {
        loadData();

        document.getElementById('addDiscountForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            selectedProducts.forEach(id => formData.append('product_ids[]', id));

            fetch("{{ route('admin.diskon.store') }}", {
                method: 'POST',
                body: formData,
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    closeModal('addDiscountModal');
                    loadData();
                    showNotification('Diskon berhasil disimpan!');
                    this.reset();
                    selectedProducts = [];
                    renderSelectedTable();
                    toggleProductSearch(false);
                }
            });
        });
        // Handle Edit Form Submit
        document.getElementById('editDiscountForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('edit_id').value;
            const formData = new FormData(this);
            selectedProducts.forEach(id => formData.append('product_ids[]', id));

            fetch(`/admin/diskon/update/${id}`, {
                method: 'POST',
                body: formData,
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    closeModal('editDiscountModal');
                    loadData();
                    showNotification('Diskon berhasil diperbarui!');
                }
            });
        });
    });


    function loadData() {
        const mode = currentMode === 'eloquent' ? 'eloquent' : 'qb';
        const status = document.getElementById('filter-status-diskon').value;
        const type = document.getElementById('filter-jenis-diskon').value;
        
        const url = `/admin/diskon/data-${mode}?status=${status}&target_type=${type}`;
        const body = document.getElementById('diskonTableBody');
        body.innerHTML = '<tr><td colspan="6" style="text-align:center">Memuat data...</td></tr>';

        fetch(url)
        .then(res => res.json())
        .then(data => {
            body.innerHTML = '';
            data.forEach(d => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>${d.name}</strong></td>
                    <td><small>${d.start_date} s/d ${d.end_date}</small></td>
                    <td><span class="badge badge-success">${d.percentage}%</span></td>
                    <td>${d.target_type === 'semua_produk' ? 'Semua Produk' : 'Produk Spesifik'}</td>
                    <td><span class="badge ${d.status === 'Aktif' ? 'badge-success' : 'badge-danger'}">${d.status}</span></td>
                    <td>
                        <button class="btn btn-secondary" title="Lihat Detail" onclick="showDetail(${JSON.stringify(d).replace(/"/g, '&quot;')})"><i class="fas fa-eye"></i></button>
                        <button class="btn btn-primary" title="Edit" onclick="openEdit(${JSON.stringify(d).replace(/"/g, '&quot;')})" style="background:#55acee; color:white"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-danger" title="Hapus" onclick="deleteDiskon(${d.id})" style="background:#ff7675; color:white"><i class="fas fa-trash"></i></button>
                    </td>
                `;
                body.appendChild(tr);
            });
        });
    }

  
    function toggleProductSearch(show) {
        document.getElementById('produkSearchContainer').style.display = show ? 'block' : 'none';
        if(!show) {
            selectedProducts = [];
            renderSelectedTable();
        }
    }

    
    function searchProducts(q, context = 'add') {
        const results = document.getElementById(context === 'add' ? 'searchResults' : 'editSearchResults');
        if(q.length < 2) {
            results.style.display = 'none';
            return;
        }
        fetch(`{{ route('admin.diskon.search-product') }}?q=${q}`)
        .then(res => res.json())
        .then(data => {
            results.innerHTML = '';
            results.style.display = 'block';
            data.forEach(p => {
                const div = document.createElement('div');
                div.style.padding = '8px 12px';
                div.style.cursor = 'pointer';
                div.style.borderBottom = '1px solid #f0f0f0';
                div.innerHTML = `<strong>${p.barcode}</strong> - ${p.name}`;
                div.onclick = () => {
                    if(!selectedProducts.includes(p.id)) {
                        selectedProducts.push(p.id);
                        addProductToTable(p, context);
                    }
                    results.style.display = 'none';
                    if(context === 'add') {
                        document.getElementById('searchProdukInput').value = '';
                    }
                };
                results.appendChild(div);
            });
        });
    }

    function addProductToTable(p, context = 'add') {
        const body = document.getElementById(context === 'add' ? 'selectedProductsBody' : 'editSelectedProductsBody');
        const tr = document.createElement('tr');
        tr.id = `row-${context}-${p.id}`;
        tr.innerHTML = `<td>${p.barcode}</td><td>${p.name}</td><td><button type="button" class="btn" onclick="removeProduct(${p.id}, '${context}')">&times;</button></td>`;
        body.appendChild(tr);
    }

    function removeProduct(id, context = 'add') {
        selectedProducts = selectedProducts.filter(pid => pid !== id);
        document.getElementById(`row-${context}-${id}`).remove();
    }

    function openEdit(d) {
        document.getElementById('edit_id').value = d.id;
        document.getElementById('edit_name').value = d.name;
        document.getElementById('edit_percentage').value = d.percentage;
        document.getElementById('edit_status').value = d.status;
        
        // Pecah datetime ke date dan time
        const start = d.start_date.split(' ');
        const end = d.end_date.split(' ');
        document.getElementById('edit_start_date').value = start[0];
        document.getElementById('edit_start_time').value = start[1] ? start[1].substring(0, 5) : '00:00';
        document.getElementById('edit_end_date').value = end[0];
        document.getElementById('edit_end_time').value = end[1] ? end[1].substring(0, 5) : '23:59';

        if(d.target_type === 'semua_produk') {
            document.getElementById('edit_target_semua').checked = true;
            toggleEditProductSearch(false);
        } else {
            document.getElementById('edit_target_spesifik').checked = true;
            toggleEditProductSearch(true);
            selectedProducts = [];
            document.getElementById('editSelectedProductsBody').innerHTML = '';
            if(d.products) {
                d.products.forEach(p => {
                    selectedProducts.push(p.id);
                    addProductToTable(p, 'edit');
                });
            }
        }
        openModal('editDiscountModal');
    }

    function toggleEditProductSearch(show) {
        document.getElementById('editProdukSearchContainer').style.display = show ? 'block' : 'none';
        if(!show) {
            selectedProducts = [];
            document.getElementById('editSelectedProductsBody').innerHTML = '';
        }
    }

    
    function showDetail(d) {
        document.getElementById('detail_name').innerText = d.name;
        document.getElementById('detail_period').innerText = `${d.start_date} - ${d.end_date}`;
        document.getElementById('detail_value').innerText = d.percentage;
        document.getElementById('detail_status').innerText = d.status;
        
        const body = document.querySelector('#detail_products_table tbody');
        body.innerHTML = '';
        if(d.target_type === 'semua_produk') {
            body.innerHTML = '<tr><td colspan="2" style="text-align:center">Berlaku untuk semua produk di toko.</td></tr>';
        } else {
            if(d.products && d.products.length > 0) {
                d.products.forEach(p => {
                    body.innerHTML += `<tr><td>${p.barcode}</td><td>${p.name}</td></tr>`;
                });
            } else {
                body.innerHTML = '<tr><td colspan="2" style="text-align:center">Tidak ada produk spesifik terdaftar.</td></tr>';
            }
        }
        openModal('detailDiskonModal');
    }

   
    function deleteDiskon(id) {
        if(confirm('Apakah Anda yakin ingin menghapus data diskon ini?')) {
            fetch(`/admin/diskon/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            })
            .then(res => res.json())
            .then(data => {
                showNotification('Data diskon berhasil dihapus!');
                loadData();
            });
        }
    }
</script>
@endsection
