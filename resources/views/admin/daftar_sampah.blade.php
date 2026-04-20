@extends('layouts.app')

@section('content')
<div style="display: flex; flex-direction: column; gap: 24px;">

    <!-- Page Header -->
    <div>
        <h2 style="margin: 0 0 4px; font-size: 24px; font-weight: 700;">Daftar Sampah</h2>
        <p style="margin: 0; color: #6b7280; font-size: 14px;">Kelola data jenis sampah</p>
    </div>

    <!-- Flash Message -->
    @if (!empty($flash))
        <div style="padding: 12px 16px; border-radius: 8px; border-left: 4px solid {{ ($flashType == 'success') ? '#10b981' : '#ef4444' }}; background: {{ ($flashType == 'success') ? '#d1fae5' : '#fee2e2' }}; color: {{ ($flashType == 'success') ? '#065f46' : '#dc2626' }}; font-size: 14px;">
            {{ $flash }}
        </div>
    @endif

    <!-- Card Container -->
    <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 10px 40px rgba(16,24,40,0.06);">
        
        <!-- Table Header with Button -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h3 style="margin: 0 0 4px; font-size: 18px; font-weight: 600;">Data Jenis Sampah</h3>
                <p style="margin: 0; color: #6b7280; font-size: 13px;">Kelola harga dan stok sampah</p>
            </div>
            <a href="#" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #059669; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; transition: background 0.2s;">
                <i class="lucide-plus" style="width: 18px; height: 18px;"></i> Tambah Sampah
            </a>
        </div>

        <!-- Table -->
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 2px solid #e5e7eb; background: #f9fafb;">
                        <th style="text-align: left; padding: 12px 16px; font-weight: 600; color: #374151;">ID</th>
                        <th style="text-align: left; padding: 12px 16px; font-weight: 600; color: #374151;">Jenis Sampah</th>
                        <th style="text-align: left; padding: 12px 16px; font-weight: 600; color: #374151;">Harga per kg (Rp)</th>
                        <th style="text-align: left; padding: 12px 16px; font-weight: 600; color: #374151;">Stok (kg)</th>
                        <th style="text-align: left; padding: 12px 16px; font-weight: 600; color: #374151;">Status</th>
                        <th style="text-align: center; padding: 12px 16px; font-weight: 600; color: #374151;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sampahList as $item)
                        @if ($item['status'] !== 'nonaktif')
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 12px 16px; color: #0f172a;">{{ $item['id_jenis'] }}</td>
                            <td style="padding: 12px 16px; color: #0f172a;">{{ $item['nama_jenis'] }}</td>
                            <td style="padding: 12px 16px; color: #0f172a;">{{ number_format($item['harga_per_kg'], 0, ',', '.') }}</td>
                            <td style="padding: 12px 16px; color: {{ ((float)$item['stok_kg'] < 5) ? '#dc2626' : '#0f172a' }}; font-weight: {{ ((float)$item['stok_kg'] < 5) ? '600' : 'normal' }};">
                                {{ number_format($item['stok_kg'], 1, ',', '.') }}
                            </td>
                            <td style="padding: 12px 16px;">
                                @if ($item['status'] === 'aktif')
                                    <span style="display: inline-block; padding: 4px 12px; background: #d1fae5; color: #065f46; border-radius: 20px; font-size: 12px; font-weight: 600;">Aktif</span>
                                @else
                                    <span style="display: inline-block; padding: 4px 12px; background: #fee2e2; color: #991b1b; border-radius: 20px; font-size: 12px; font-weight: 600;">Nonaktif</span>
                                @endif
                            </td>
                            <td style="padding: 12px 16px; text-align: center;">
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <a href="#" style="display: inline-flex; align-items: center; gap: 4px; padding: 6px 12px; background: #3b82f6; color: white; border: none; border-radius: 6px; font-size: 12px; cursor: pointer; text-decoration: none; transition: background 0.2s;">
                                        <i class="lucide-pencil" style="width: 14px; height: 14px;"></i> Edit
                                    </a>
                                    <form method="POST" style="display: inline-block;" onsubmit="return confirm('Hapus sampah {{ addslashes($item['nama_jenis']) }}?')">
                                        @csrf
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="{{ $item['id_jenis'] }}">
                                        <button type="submit" style="display: inline-flex; align-items: center; gap: 4px; padding: 6px 12px; background: #dc2626; color: white; border: none; border-radius: 6px; font-size: 12px; cursor: pointer; transition: background 0.2s;">
                                            <i class="lucide-trash-2" style="width: 14px; height: 14px;"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 20px; color: #6b7280;">
                                Tidak ada data sampah. <a href="#" style="color: #3b82f6;">Tambah sampah pertama</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
