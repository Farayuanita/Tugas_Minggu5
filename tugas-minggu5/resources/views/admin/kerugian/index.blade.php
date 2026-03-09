@extends('layouts.admin')

@section('title', 'Manajemen Kerugian & Return')
@section('header_title', 'Produk Kerugian & Return')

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
        <span class="filter-label">Outlet:</span>
        <select id="filter-toko-rusak" class="select-input" onchange="loadData()">
            <option value="semua">Semua Outlet</option>
        </select>

        <span class="filter-label">Status:</span>
        <select id="filter-status-rusak" class="select-input" onchange="loadData()">
            <option value="semua">Semua Status</option>
            <option value="Pending">Pending</option>
            <option value="Disetujui Retur">Disetujui Return</option>
            <option value="Kerugian Tetap">Kerugian Tetap</option>
        </select>

        <button class="btn btn-primary" style="margin-left: auto" onclick="openModal('addRusakModal')">
            <i class="fas fa-plus"></i> Catat Kerugian
        </button>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Outlet</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Alasan</th>
                <th>Nilai (Rp)</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="rusakTableBody">
            <tr><td colspan="8" style="text-align: center;">Memuat data...</td></tr>
        </tbody>
    </table>
</div>

<!-- Modal: Catat Kerugian Baru -->
<div class="modal-overlay" id="addRusakModalOverlay"></div>
<div class="modal" id="addRusakModal">
    <div class="modal-header">
        <h3>Catat Kerugian / Return</h3>
        <button class="btn" onclick="closeModal('addRusakModal')">&times;</button>
    </div>
    <form id="addRusakForm">
        @csrf
        <div class="form-group">
            <label>Pilih Outlet</label>
            <select name="outlet_id" id="addRusakOutlet" required onchange="onOutletChange(this.value)">
                <option value="">-- Pilih Outlet --</option>
            </select>
        </div>

        <div class="form-group">
            <label>Pilih Produk</label>
            <select name="product_id" id="addRusakProduk" required disabled onchange="onProductChange(this.value)">
                <option value="">-- Pilih Outlet Dulu --</option>
            </select>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Jumlah Unit</label>
                <input type="number" name="quantity" id="addRusakJumlah" min="1" required disabled oninput="calculateLoss()" />
            </div>
            <div class="form-group">
                <label>Alasan</label>
                <select name="reason" id="addRusakAlasan" required>
                    <option value="">-- Pilih Alasan --</option>
                    <option value="Expired">Kadaluarsa (Expired)</option>
                    <option value="Rusak Fisik">Kemasan Rusak</option>
                    <option value="Salah Kirim">Salah Kirim / Retur</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Estimasi Nilai Kerugian</label>
            <input type="text" id="addRusakKerugian" readonly style="background: #fdfdfd; font-weight: 700; color: var(--primary);" value="Rp 0" />
            <input type="hidden" name="loss_value" id="loss_value_hidden">
        </div>

        <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 1rem;">
            <button type="button" class="btn btn-secondary" onclick="closeModal('addRusakModal')">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Laporan</button>
        </div>
    </form>
</div>

<!-- Modal: Verifikasi Kerugian -->
<div class="modal-overlay" id="verifRusakModalOverlay"></div>
<div class="modal" id="verifRusakModal">
    <div class="modal-header">
        <h3>Verifikasi Laporan</h3>
        <button class="btn" onclick="closeModal('verifRusakModal')">&times;</button>
    </div>
    <div style="background: var(--light); padding: 1.5rem; border-radius: 15px; margin-bottom: 2rem; line-height: 2;">
        <input type="hidden" id="verifId">
        <p><strong>Nama Produk:</strong> <span id="verifProduk"></span></p>
        <p><strong>Outlet Asal:</strong> <span id="verifOutlet"></span></p>
        <p><strong>Jumlah Unit:</strong> <span id="verifJumlah"></span></p>
        <p><strong>Total Nilai:</strong> Rp <span id="verifNilai"></span></p>
        <p><strong>Status Saat Ini:</strong> <span id="verifStatus"></span></p>
    </div>
    <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 1rem;">
        <button type="button" class="btn" onclick="verifyLoss('Kerugian Tetap')" style="background: var(--danger); color: white;">Tandai Kerugian Tetap</button>
        <button type="button" class="btn" onclick="verifyLoss('Disetujui Retur')" style="background: var(--success); color: #00b894;">Setujui Return</button>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let products = [];
    let currentPrice = 0;

    document.addEventListener('DOMContentLoaded', () => {
        loadOutlets();
        loadProducts();
        loadData();

        document.getElementById('addRusakForm').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch("{{ route('admin.kerugian.store') }}", {
                method: 'POST',
                body: new FormData(this),
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            })
            .then(res => res.json())
            .then(data => {
                closeModal('addRusakModal');
                loadData();
                showNotification('Laporan kerugian berhasil disimpan!');
                this.reset();
                onOutletChange(''); // Reset state dropdown
            });
        });
    });


    function loadOutlets() {
        fetch("{{ route('admin.outlet.data.eloquent') }}")
        .then(res => res.json())
        .then(data => {
            const filter = document.getElementById('filter-toko-rusak');
            const addSelect = document.getElementById('addRusakOutlet');
            data.forEach(o => {
                const opt = `<option value="${o.id}">${o.name}</option>`;
                filter.innerHTML += opt;
                addSelect.innerHTML += opt;
            });
        });
    }


    function loadProducts() {
        fetch("{{ route('admin.diskon.search-product') }}?q=")
        .then(res => res.json())
        .then(data => {
            products = data;
            const select = document.getElementById('addRusakProduk');
            select.innerHTML = '<option value="">-- Pilih Produk --</option>';
            data.forEach(p => {
                select.innerHTML += `<option value="${p.id}">${p.name} (${p.barcode})</option>`;
            });
        });
    }

    function onOutletChange(val) {
        document.getElementById('addRusakProduk').disabled = !val;
    }

    function onProductChange(id) {
        const prod = products.find(p => p.id == id);
        currentPrice = prod ? prod.buy_price : 0;
        document.getElementById('addRusakJumlah').disabled = !id;
        calculateLoss();
    }

    function calculateLoss() {
        const qty = document.getElementById('addRusakJumlah').value;
        const total = (qty || 0) * currentPrice;
        document.getElementById('addRusakKerugian').value = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('loss_value_hidden').value = total;
    }


    function loadData() {
        const mode = currentMode === 'eloquent' ? 'eloquent' : 'qb';
        const outlet = document.getElementById('filter-toko-rusak').value;
        const status = document.getElementById('filter-status-rusak').value;
        
        const url = `/admin/kerugian/data-${mode}?outlet_id=${outlet}&status=${status}`;
        const body = document.getElementById('rusakTableBody');
        body.innerHTML = '<tr><td colspan="8" style="text-align:center">Memuat data kerugian...</td></tr>';

        fetch(url)
        .then(res => res.json())
        .then(data => {
            body.innerHTML = '';
            if(data.length === 0) {
                body.innerHTML = '<tr><td colspan="8" style="text-align:center">Tidak ditemukan data yang sesuai filter.</td></tr>';
                return;
            }
            data.forEach(d => {
                const tr = document.createElement('tr');
                const date = new Date(d.created_at).toLocaleDateString('id-ID');
                const outletName = d.outlet ? d.outlet.name : (d.outlet_name || '-');
                const prodName = d.product ? d.product.name : (d.product_name || '-');
                
                tr.innerHTML = `
                    <td>${date}</td>
                    <td>${outletName}</td>
                    <td><strong>${prodName}</strong></td>
                    <td>${d.quantity}</td>
                    <td><small>${d.reason}</small></td>
                    <td>${parseFloat(d.loss_value).toLocaleString('id-ID')}</td>
                    <td><span class="badge ${getStatusClass(d.status)}">${d.status}</span></td>
                    <td>
                        ${d.status === 'Pending' ? 
                            `<button class="btn btn-secondary" onclick="openVerif(${JSON.stringify(d).replace(/"/g, '&quot;')})"><i class="fas fa-check-circle"></i></button>` : 
                            '<i class="fas fa-lock" style="color:#ccc" title="Terkunci (Sudah Terverifikasi)"></i>'}
                    </td>
                `;
                body.appendChild(tr);
            });
        });
    }

    function getStatusClass(s) {
        if(s === 'Pending') return 'badge-secondary';
        if(s === 'Disetujui Retur') return 'badge-success';
        return 'badge-danger';
    }

    function openVerif(d) {
        const prodName = d.product ? d.product.name : (d.product_name || '-');
        const outletName = d.outlet ? d.outlet.name : (d.outlet_name || '-');
        
        document.getElementById('verifId').value = d.id;
        document.getElementById('verifProduk').innerText = prodName;
        document.getElementById('verifOutlet').innerText = outletName;
        document.getElementById('verifJumlah').innerText = d.quantity;
        document.getElementById('verifNilai').innerText = parseFloat(d.loss_value).toLocaleString('id-ID');
        document.getElementById('verifStatus').innerText = d.status;
        openModal('verifRusakModal');
    }


    function verifyLoss(status) {
        const id = document.getElementById('verifId').value;
        fetch(`/admin/kerugian/verify/${id}`, {
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ status: status })
        })
        .then(res => res.json())
        .then(() => {
            closeModal('verifRusakModal');
            loadData();
            showNotification('Status laporan telah diperbarui!');
        });
    }
</script>
@endsection
