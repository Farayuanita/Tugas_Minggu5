@extends('layouts.admin')

@section('title', 'Manajemen Outlet')
@section('header_title', 'Daftar Cabang & Outlet')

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
        <span class="filter-label">Status Link:</span>
        <select id="filter-status-outlet" class="select-input" onchange="loadData()">
            <option value="semua">Semua Status</option>
            <option value="true">Aktif</option>
            <option value="false">Nonaktif</option>
        </select>

        <button class="btn btn-primary" style="margin-left: auto" onclick="openModal('addOutletModal')">
            <i class="fas fa-plus"></i> Tambah Outlet Baru
        </button>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Outlet</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="outletTableBody">
            <tr><td colspan="6" style="text-align: center;">Memuat data outlet...</td></tr>
        </tbody>
    </table>
</div>

<!-- Modal: Tambah Outlet Baru -->
<div class="modal-overlay" id="addOutletModalOverlay"></div>
<div class="modal" id="addOutletModal">
    <div class="modal-header">
        <h3>Tambah Outlet Baru</h3>
        <button class="btn" onclick="closeModal('addOutletModal')">&times;</button>
    </div>
    <form id="addOutletForm">
        @csrf
        <div class="form-group">
            <label>Kode Outlet</label>
            <input type="text" name="code" placeholder="Misal: OUT001" required />
        </div>
        <div class="form-group">
            <label>Nama Outlet / Cabang</label>
            <input type="text" name="name" placeholder="Nama Cabang" required />
        </div>
        <div class="form-group">
            <label>Lokasi / Alamat Lengkap</label>
            <textarea name="location" rows="2" placeholder="Alamat lengkap outlet" required></textarea>
        </div>
        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" name="phone" placeholder="Contoh: 031-xxxxxx atau 0812..." />
        </div>
        <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 1rem;">
            <button type="button" class="btn btn-secondary" onclick="closeModal('addOutletModal')">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Outlet</button>
        </div>
    </form>
</div>

<!-- Modal: Edit Data Outlet -->
<div class="modal-overlay" id="editOutletModalOverlay"></div>
<div class="modal" id="editOutletModal">
    <div class="modal-header">
        <h3>Edit Data Outlet</h3>
        <button class="btn" onclick="closeModal('editOutletModal')">&times;</button>
    </div>
    <form id="editOutletForm">
        @csrf
        <input type="hidden" id="edit_id">
        <div class="form-group">
            <label>Kode Outlet</label>
            <input type="text" name="code" id="edit_code" required />
        </div>
        <div class="form-group">
            <label>Nama Outlet</label>
            <input type="text" name="name" id="edit_name" required />
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="location" id="edit_location" rows="2" required></textarea>
        </div>
        <div class="form-group">
            <label>Telepon</label>
            <input type="text" name="phone" id="edit_phone" />
        </div>
        <div class="form-group">
            <label>Status Operasional</label>
            <select name="status" id="edit_status">
                <option value="true">Aktif</option>
                <option value="false">Nonaktif (Tutup)</option>
            </select>
        </div>
        <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 1rem;">
            <button type="button" class="btn btn-secondary" onclick="closeModal('editOutletModal')">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        loadData();

        document.getElementById('addOutletForm').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch("{{ route('admin.outlet.store') }}", {
                method: 'POST',
                body: new FormData(this),
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    closeModal('addOutletModal');
                    loadData();
                    showNotification('Outlet baru berhasil ditambahkan!');
                    this.reset();
                }
            });
        });

        document.getElementById('editOutletForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('edit_id').value;
            fetch(`/admin/outlet/update/${id}`, {
                method: 'POST',
                body: new FormData(this),
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            })
            .then(res => res.json())
            .then(data => {
                closeModal('editOutletModal');
                loadData();
                showNotification('Data outlet berhasil diperbarui!');
            });
        });
    });


    function loadData() {
        const mode = currentMode === 'eloquent' ? 'eloquent' : 'qb';
        const status = document.getElementById('filter-status-outlet').value;
        
        const url = `/admin/outlet/data-${mode}?status=${status}`;
        const body = document.getElementById('outletTableBody');
        body.innerHTML = '<tr><td colspan="6" style="text-align:center">Memuat data outlet...</td></tr>';

        fetch(url)
        .then(res => res.json())
        .then(data => {
            body.innerHTML = '';
            data.forEach(d => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><code>${d.code}</code></td>
                    <td><strong>${d.name}</strong></td>
                    <td><small>${d.location}</small></td>
                    <td>${d.phone || '-'}</td>
                    <td><span class="badge ${d.is_active ? 'badge-success' : 'badge-danger'}">${d.is_active ? 'Aktif' : 'Nonaktif'}</span></td>
                    <td>
                        <button class="btn btn-secondary" title="Edit" onclick="openEdit(${JSON.stringify(d).replace(/"/g, '&quot;')})"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-danger" title="Hapus" onclick="deleteOutlet(${d.id})" style="background:#ff7675; color:white"><i class="fas fa-trash"></i></button>
                    </td>
                `;
                body.appendChild(tr);
            });
        });
    }


    function openEdit(d) {
        document.getElementById('edit_id').value = d.id;
        document.getElementById('edit_code').value = d.code;
        document.getElementById('edit_name').value = d.name;
        document.getElementById('edit_location').value = d.location;
        document.getElementById('edit_phone').value = d.phone;
        document.getElementById('edit_status').value = d.is_active ? 'true' : 'false';
        openModal('editOutletModal');
    }

    
    function deleteOutlet(id) {
        if(confirm('Apakah Anda yakin ingin menghapus data outlet ini?')) {
            fetch(`/admin/outlet/delete/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            })
            .then(() => {
                loadData();
                showNotification('Outlet telah dihapus dari sistem.');
            });
        }
    }
</script>
@endsection
