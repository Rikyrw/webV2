@extends('layouts.app')

@section('content')
<!-- HEADER -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px;">
    <div>
        <h1 style="margin: 0 0 4px 0; font-size: 28px; font-weight: 700; color: white;">Pengaturan Admin</h1>
        <p style="margin: 0; color: rgba(255, 255, 255, 0.7); font-size: 14px;">Kelola akun administrator 
            <span style="background: #7c3aed; color: white; padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">Super Admin Only</span>
        </p>
    </div>

    <button onclick="openTambahAdmin()" style="background-color: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600; transition: all 0.2s;">
        <i class="lucide-plus" style="width: 18px; height: 18px;"></i>
        <span>Tambah Admin</span>
    </button>
</div>

<!-- ADMIN LIST TABLE -->
<div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 20px; overflow-x: auto;">
    <h3 style="margin: 0 0 20px 0; font-size: 16px; font-weight: 700; color: white;">Daftar Admin</h3>

    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <thead>
            <tr style="border-bottom: 2px solid rgba(255,255,255,0.1);">
                <th style="padding: 12px; text-align: left; color: rgba(255,255,255,0.8); font-weight: 600; white-space: nowrap;">Username</th>
                <th style="padding: 12px; text-align: left; color: rgba(255,255,255,0.8); font-weight: 600;">Nama</th>
                <th style="padding: 12px; text-align: left; color: rgba(255,255,255,0.8); font-weight: 600;">Email</th>
                <th style="padding: 12px; text-align: left; color: rgba(255,255,255,0.8); font-weight: 600;">Role</th>
                <th style="padding: 12px; text-align: left; color: rgba(255,255,255,0.8); font-weight: 600;">Status</th>
                <th style="padding: 12px; text-align: center; color: rgba(255,255,255,0.8); font-weight: 600;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($admins as $admin)
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); transition: background 0.2s;">
                    <td style="padding: 12px; color: white;">{{ $admin['username'] ?? '-' }}</td>
                    <td style="padding: 12px; color: white;">{{ $admin['nama_lengkap'] }}</td>
                    <td style="padding: 12px; color: rgba(255,255,255,0.8);">{{ $admin['email'] }}</td>
                    <td style="padding: 12px; color: white;">
                        <span style="background: rgba(16, 185, 129, 0.2); color: #10b981; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                            {{ ucfirst(str_replace('superadmin', 'Super Admin', $admin['role'])) }}
                        </span>
                    </td>
                    <td style="padding: 12px;">
                        <span style="background: {{ ($admin['status'] ?? 'aktif') === 'aktif' ? 'rgba(16, 185, 129, 0.2)' : 'rgba(239, 68, 68, 0.2)' }}; color: {{ ($admin['status'] ?? 'aktif') === 'aktif' ? '#10b981' : '#ef4444' }}; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; text-transform: capitalize;">
                            {{ $admin['status'] ?? 'aktif' }}
                        </span>
                    </td>
                    <td style="padding: 12px; text-align: center;">
                        <div style="display: flex; gap: 8px; justify-content: center;">
                            <button onclick="openEditAdmin({{ json_encode($admin) }})" style="background-color: #3b82f6; color: white; border: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; cursor: pointer; font-weight: 600; transition: all 0.2s;">
                                Edit
                            </button>
                            @if(auth()->user()->id !== $admin['id_admin'])
                                <button onclick="deleteAdmin({{ $admin['id_admin'] }})" style="background-color: #ef4444; color: white; border: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; cursor: pointer; font-weight: 600; transition: all 0.2s;">
                                    Hapus
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 20px; text-align: center; color: rgba(255,255,255,0.6);">Tidak ada data admin</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- OVERLAY -->
<div id="overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 999;"></div>

<!-- MODAL TAMBAH ADMIN -->
<div id="modalTambah" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #1a1a2e; border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 30px; z-index: 1000; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
    <h2 style="margin: 0 0 20px 0; font-size: 20px; font-weight: 700; color: white;">Tambah Admin Baru</h2>

    <form id="formTambah" style="display: flex; flex-direction: column; gap: 15px;">
        <input type="hidden" name="action" value="add">

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;" />
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap" required style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;" />
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;" />
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;" />
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">No. HP</label>
            <input type="text" name="no_hp" placeholder="Masukkan nomor HP" style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;" />
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Alamat</label>
            <textarea name="alamat" placeholder="Masukkan alamat" style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px; resize: vertical; min-height: 80px;"></textarea>
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Role</label>
            <select name="role" required style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;">
                <option value="operator" style="background: #1a1a2e;">Operator</option>
                <option value="admin" style="background: #1a1a2e;">Admin</option>
                <option value="superadmin" style="background: #1a1a2e;">Super Admin</option>
            </select>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 10px;">
            <button type="button" onclick="closeModal()" style="flex: 1; padding: 10px; background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; font-size: 14px; cursor: pointer; font-weight: 600; transition: all 0.2s;">
                Batal
            </button>
            <button type="submit" style="flex: 1; padding: 10px; background: #10b981; color: white; border: none; border-radius: 6px; font-size: 14px; cursor: pointer; font-weight: 600; transition: all 0.2s;">
                Simpan
            </button>
        </div>
    </form>
</div>

<!-- MODAL EDIT ADMIN -->
<div id="modalEdit" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #1a1a2e; border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 30px; z-index: 1000; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
    <h2 style="margin: 0 0 20px 0; font-size: 20px; font-weight: 700; color: white;">Edit Admin</h2>

    <form id="formEdit" style="display: flex; flex-direction: column; gap: 15px;">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id_admin" id="edit_id" />

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Username</label>
            <input type="text" id="edit_username" name="username" required style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;" />
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Nama Lengkap</label>
            <input type="text" id="edit_nama" name="nama_lengkap" required style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;" />
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Email</label>
            <input type="email" id="edit_email" name="email" required style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;" />
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Password (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah" style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;" />
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">No. HP</label>
            <input type="text" id="edit_no_hp" name="no_hp" style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;" />
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Alamat</label>
            <textarea id="edit_alamat" name="alamat" style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px; resize: vertical; min-height: 80px;"></textarea>
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Role</label>
            <select id="edit_role" name="role" required style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;">
                <option value="operator" style="background: #1a1a2e;">Operator</option>
                <option value="admin" style="background: #1a1a2e;">Admin</option>
                <option value="superadmin" style="background: #1a1a2e;">Super Admin</option>
            </select>
        </div>

        <div>
            <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 14px; font-weight: 600;">Status</label>
            <select id="edit_status" name="status" required style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 14px;">
                <option value="aktif" style="background: #1a1a2e;">Aktif</option>
                <option value="nonaktif" style="background: #1a1a2e;">Nonaktif</option>
            </select>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 10px;">
            <button type="button" onclick="closeModal()" style="flex: 1; padding: 10px; background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; font-size: 14px; cursor: pointer; font-weight: 600; transition: all 0.2s;">
                Batal
            </button>
            <button type="submit" style="flex: 1; padding: 10px; background: #10b981; color: white; border: none; border-radius: 6px; font-size: 14px; cursor: pointer; font-weight: 600; transition: all 0.2s;">
                Update
            </button>
        </div>
    </form>
</div>

<style>
    table tbody tr:hover {
        background: rgba(16, 185, 129, 0.1);
    }
    
    button:hover {
        opacity: 0.9 !important;
    }
    
    @media (max-width: 768px) {
        table {
            font-size: 12px;
        }
        
        table th,
        table td {
            padding: 8px !important;
        }
    }
</style>

<script>
    const overlay = document.getElementById('overlay');
    const modalTambah = document.getElementById('modalTambah');
    const modalEdit = document.getElementById('modalEdit');
    const formTambah = document.getElementById('formTambah');
    const formEdit = document.getElementById('formEdit');

    // Open Tambah Modal
    function openTambahAdmin() {
        overlay.style.display = 'block';
        modalTambah.style.display = 'block';
        formTambah.reset();
    }

    // Open Edit Modal
    function openEditAdmin(admin) {
        overlay.style.display = 'block';
        modalEdit.style.display = 'block';

        document.getElementById('edit_id').value = admin.id_admin;
        document.getElementById('edit_username').value = admin.username || '';
        document.getElementById('edit_nama').value = admin.nama_lengkap;
        document.getElementById('edit_email').value = admin.email;
        document.getElementById('edit_role').value = admin.role;
        document.getElementById('edit_status').value = admin.status || 'aktif';
        document.getElementById('edit_no_hp').value = admin.no_hp || '';
        document.getElementById('edit_alamat').value = admin.alamat || '';
    }

    // Close Modal
    function closeModal() {
        overlay.style.display = 'none';
        modalTambah.style.display = 'none';
        modalEdit.style.display = 'none';
    }

    // Delete Admin
    function deleteAdmin(id) {
        if (confirm('Apakah Anda yakin ingin menghapus admin ini?')) {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id_admin', id);

            fetch('{{ url("/admin/pengaturan/action") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                alert('Terjadi kesalahan: ' + error);
            });
        }
    }

    // Form Tambah Submit
    formTambah.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('{{ url("/admin/pengaturan/action") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan: ' + error);
        });
    });

    // Form Edit Submit
    formEdit.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('{{ url("/admin/pengaturan/action") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan: ' + error);
        });
    });

    // Close modal when overlay clicked
    overlay.addEventListener('click', closeModal);
</script>
@endsection
