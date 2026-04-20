@extends('layouts.app')

@section('content')
<div style="display: flex; flex-direction: column; gap: 20px;">

    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="margin: 0 0 4px; font-size: 24px;">Daftar Nasabah</h2>
            <p style="margin: 0; color: #6b7280; font-size: 14px;">Kelola data nasabah</p>
        </div>
    </div>

    <!-- Flash Message -->
    @if (!empty($flash))
        <div style="padding: 12px 16px; background: #d1fae5; border-left: 4px solid #10b981; border-radius: 4px; color: #065f46; font-weight: 600;">
            {{ $flash }}
        </div>
    @endif

    <!-- Card Container -->
    <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 10px 40px rgba(16,24,40,0.06);">
        
        <!-- Table Header with Filters -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 16px; flex-wrap: wrap;">
            <h3 style="margin: 0; font-size: 18px;">Daftar Semua Nasabah</h3>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <div style="position: relative;">
                    <select class="filter-select" style="padding: 8px 12px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 14px; background: white; cursor: pointer;">
                        <option>Semua</option>
                        <option>Aktif</option>
                        <option>Menunggu</option>
                        <option>Nonaktif</option>
                    </select>
                </div>
                <input
                    type="text"
                    class="filter-search"
                    placeholder="Cari nasabah..."
                    style="padding: 8px 12px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 14px; min-width: 200px;"
                />
            </div>
        </div>

        <!-- Table -->
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 2px solid #e5e7eb; background: #f9fafb;">
                        <th style="text-align: left; padding: 12px; font-weight: 600; color: #374151;">No. Rekening</th>
                        <th style="text-align: left; padding: 12px; font-weight: 600; color: #374151;">Nama</th>
                        <th style="text-align: left; padding: 12px; font-weight: 600; color: #374151;">Alamat</th>
                        <th style="text-align: left; padding: 12px; font-weight: 600; color: #374151;">No. HP</th>
                        <th style="text-align: left; padding: 12px; font-weight: 600; color: #374151;">Saldo</th>
                        <th style="text-align: left; padding: 12px; font-weight: 600; color: #374151;">Status</th>
                        <th style="text-align: center; padding: 12px; font-weight: 600; color: #374151;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($nasabahs as $n)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 12px; color: #0f172a;">{{ $n['id_nasabah'] }}</td>
                            <td style="padding: 12px; color: #0f172a;">{{ $n['nama_nasabah'] }}</td>
                            <td style="padding: 12px; color: #0f172a; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $n['alamat'] }}</td>
                            <td style="padding: 12px; color: #0f172a;">{{ $n['no_hp'] }}</td>
                            <td style="padding: 12px; color: #0f172a;">Rp {{ number_format($n['saldo'], 0, ',', '.') }}</td>
                            <td style="padding: 12px;">
                                @if ($n['status_akun'] === 'aktif')
                                    <span style="display: inline-block; padding: 4px 12px; background: #d1fae5; color: #065f46; border-radius: 20px; font-size: 12px; font-weight: 600;">Aktif</span>
                                @elseif ($n['status_akun'] === 'menunggu')
                                    <span style="display: inline-block; padding: 4px 12px; background: #fef3c7; color: #92400e; border-radius: 20px; font-size: 12px; font-weight: 600;">Menunggu</span>
                                @elseif ($n['status_akun'] === 'nonaktif')
                                    <span style="display: inline-block; padding: 4px 12px; background: #fee2e2; color: #991b1b; border-radius: 20px; font-size: 12px; font-weight: 600;">Ditolak</span>
                                @else
                                    <span style="display: inline-block; padding: 4px 12px; background: #e5e7eb; color: #374151; border-radius: 20px; font-size: 12px; font-weight: 600;">{{ $n['status_akun'] }}</span>
                                @endif
                            </td>
                            <td style="padding: 12px; text-align: center;">
                                @if ($n['status_akun'] === 'menunggu')
                                    <form method="POST" class="action-form" style="display: inline-block; margin-right: 6px;">
                                        @csrf
                                        <input type="hidden" name="id_nasabah" value="{{ $n['id_nasabah'] }}">
                                        <input type="hidden" name="action" value="aktifkan">
                                        <button type="submit" style="padding: 6px 12px; background: #10b981; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600;">Aktifkan</button>
                                    </form>
                                    <form method="POST" class="action-form" style="display: inline-block;">
                                        @csrf
                                        <input type="hidden" name="id_nasabah" value="{{ $n['id_nasabah'] }}">
                                        <input type="hidden" name="action" value="tolak">
                                        <button type="submit" style="padding: 6px 12px; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600;">Tolak</button>
                                    </form>
                                @else
                                    <a href="#" style="padding: 6px 12px; background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block; margin-right: 6px;">Edit</a>
                                    <form method="POST" action="#" class="action-form" style="display: inline-block; margin: 0 6px;">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $n['id_nasabah'] }}">
                                        <button type="submit" style="padding: 6px 12px; background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600;">Hapus</button>
                                    </form>
                                    <a href="#" style="padding: 6px 12px; background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">Riwayat</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 24px; text-align: center; color: #6b7280;">Tidak ada data nasabah</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

<!-- Confirmation Modal -->
<!-- <div id="adminConfirmModal" class="modal-backdrop" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 9999;">
    <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); min-width: 300px; max-width: 400px;">
        <h3 id="adminConfirmTitle" style="margin: 0 0 12px; font-size: 18px; font-weight: 600;">Konfirmasi</h3>
        <p id="adminConfirmMessage" style="margin: 0 0 24px; color: #6b7280; font-size: 14px;">Apakah Anda yakin?</p>
        <div style="display: flex; gap: 12px; justify-content: flex-end;">
            <button id="adminConfirmCancel" style="padding: 8px 16px; background: white; color: #374151; border: 1px solid #d1d5db; border-radius: 6px; cursor: pointer; font-weight: 600;">Batal</button>
            <button id="adminConfirmOk" style="padding: 8px 16px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">Lanjutkan</button>
        </div>
    </div>
</div> -->

<script>
(function() {
    let pendingForm = null;
    const modal = document.getElementById('adminConfirmModal');
    const msgEl = document.getElementById('adminConfirmMessage');
    const titleEl = document.getElementById('adminConfirmTitle');

    function showModal(title, message) {
        titleEl.textContent = title || 'Konfirmasi';
        msgEl.textContent = message || '';
        modal.style.display = 'flex';
    }

    function hideModal() {
        modal.style.display = 'none';
    }

    document.querySelectorAll('.action-form').forEach(function(f) {
        f.addEventListener('submit', function(e) {
            e.preventDefault();
            pendingForm = f;
            
            const actionInput = f.querySelector('input[name="action"]');
            let message = 'Tindakan akan diproses. Lanjutkan?';
            
            if (actionInput) {
                const a = actionInput.value;
                if (a === 'aktifkan') message = 'Aktifkan akun nasabah ini?';
                else if (a === 'tolak') message = 'Tolak (nonaktifkan) akun nasabah ini?';
            } else {
                message = 'Hapus nasabah ini? Tindakan tidak dapat dibatalkan.';
            }
            
            showModal('Konfirmasi Aksi', message);
        });
    });

    document.getElementById('adminConfirmCancel').addEventListener('click', function() {
        pendingForm = null;
        hideModal();
    });

    document.getElementById('adminConfirmOk').addEventListener('click', function() {
        if (!pendingForm) {
            hideModal();
            return;
        }
        
        const btn = pendingForm.querySelector('button[type=submit]');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = 'Memproses...';
        }
        
        pendingForm.submit();
        pendingForm = null;
        hideModal();
    });
})();
</script>

@endsection
