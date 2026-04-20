@extends('layouts.app')

@section('content')
<div class="page-header">
    <h2>Laporan</h2>
    <p>Generate otomatis</p>
</div>

<!-- FILTER PERIODE -->
<div style="display: flex; gap: 15px; margin-bottom: 30px; align-items: center;">
    <label for="periode" style="color: rgba(255, 255, 255, 0.8); font-size: 14px; font-weight: 500;">Periode</label>
    <div style="position: relative; width: 180px;">
        <select id="periode" name="periode" style="width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.3); border-radius: 6px; font-size: 14px; cursor: pointer;">
            <option value="today" {{ ($period == 'today') ? 'selected' : '' }}>Hari Ini</option>
            <option value="week" {{ ($period == 'week') ? 'selected' : '' }}>Minggu Ini</option>
            <option value="month" {{ ($period == 'month') ? 'selected' : '' }}>Bulan Ini</option>
            <option value="year" {{ ($period == 'year') ? 'selected' : '' }}>Tahun Ini</option>
        </select>
    </div>
</div>

<!-- GRID LAPORAN -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
    <!-- Laporan Keuangan -->
    <div style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.35) 0%, rgba(5, 150, 105, 0.35) 100%); border: 2px solid rgba(16, 185, 129, 0.6); border-radius: 12px; padding: 20px; backdrop-filter: blur(10px);">
        <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 20px;">
            <div>
                <h3 style="margin: 0 0 4px 0; font-size: 16px; font-weight: 700; color: #000000;">Laporan Keuangan</h3>
                <p style="margin: 0; font-size: 13px; color: #000000; font-weight: 500;">Ringkasan pemasukan & pengeluaran</p>
            </div>
            <i class="lucide-wallet" style="width: 28px; height: 28px; color: #10b981; flex-shrink: 0;"></i>
        </div>

        <!-- Summary -->
        <div style="background: rgba(16, 185, 129, 0.25); border-radius: 8px; padding: 15px; margin-bottom: 20px;">
            <h4 style="margin: 0 0 15px 0; font-size: 12px; font-weight: 700; color: #000000; text-transform: uppercase; letter-spacing: 0.5px;">Ringkasan</h4>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 15px;">
                <div>
                    <div style="font-size: 12px; color: #000000; margin-bottom: 6px; font-weight: 600;">Total Setoran</div>
                    <div style="font-size: 15px; font-weight: 800; color: #000000;">Rp {{ number_format($totalSetoran, 0, ',', '.') }}</div>
                    <div style="font-size: 11px; color: #000000; margin-top: 4px; font-weight: 600;">{{ $totalSetoranCount }} transaksi</div>
                </div>
                <div>
                    <div style="font-size: 12px; color: #000000; margin-bottom: 6px; font-weight: 600;">Total Penarikan</div>
                    <div style="font-size: 15px; font-weight: 800; color: #000000;">Rp {{ number_format($totalPenarikan, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div style="font-size: 12px; color: #000000; margin-bottom: 6px; font-weight: 600;">Saldo Akhir</div>
                    <div style="font-size: 15px; font-weight: 800; color: #000000;">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <!-- Export Buttons -->
        <div>
            <h4 style="margin: 0 0 12px 0; font-size: 12px; font-weight: 700; color: #000000; text-transform: uppercase; letter-spacing: 0.5px;">Ekspor</h4>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="#" style="background-color: #28a745; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-weight: 600; font-size: 13px; transition: all 0.2s;">
                    <i class="lucide-file-spreadsheet" style="width: 16px; height: 16px;"></i>
                    <span>Excel</span>
                </a>
                <a href="#" style="background-color: #dc3545; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-weight: 600; font-size: 13px; transition: all 0.2s;">
                    <i class="lucide-file-text" style="width: 16px; height: 16px;"></i>
                    <span>PDF</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Laporan Sampah Masuk -->
    <div style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.35) 0%, rgba(5, 150, 105, 0.35) 100%); border: 2px solid rgba(16, 185, 129, 0.6); border-radius: 12px; padding: 20px; backdrop-filter: blur(10px);">
        <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 20px;">
            <div>
                <h3 style="margin: 0 0 4px 0; font-size: 16px; font-weight: 700; color: #000000;">Laporan Sampah Masuk</h3>
                <p style="margin: 0; font-size: 13px; color: #000000; font-weight: 500;">Detail jenis & berat sampah</p>
            </div>
            <i class="lucide-recycle" style="width: 28px; height: 28px; color: #10b981; flex-shrink: 0;"></i>
        </div>

        <!-- Composition -->
        <div style="background: rgba(16, 185, 129, 0.25); border-radius: 8px; padding: 15px; margin-bottom: 20px;">
            <h4 style="margin: 0 0 15px 0; font-size: 12px; font-weight: 700; color: #000000; text-transform: uppercase; letter-spacing: 0.5px;">Komposisi Sampah</h4>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @forelse($composition as $jenis => $berat)
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 13px; color: #000000; font-weight: 600;">{{ $jenis }}</span>
                    <span style="font-size: 13px; font-weight: 800; color: #000000;">{{ number_format($berat, 1, ',', '.') }} kg</span>
                </div>
                @empty
                <p style="color: #000000; font-weight: 600;">Tidak ada data</p>
                @endforelse
            </div>
        </div>

        <!-- Export Buttons -->
        <div>
            <h4 style="margin: 0 0 12px 0; font-size: 12px; font-weight: 700; color: #000000; text-transform: uppercase; letter-spacing: 0.5px;">Ekspor</h4>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="#" style="background-color: #28a745; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-weight: 600; font-size: 13px; transition: all 0.2s;">
                    <i class="lucide-file-spreadsheet" style="width: 16px; height: 16px;"></i>
                    <span>Excel</span>
                </a>
                <a href="#" style="background-color: #dc3545; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-weight: 600; font-size: 13px; transition: all 0.2s;">
                    <i class="lucide-file-text" style="width: 16px; height: 16px;"></i>
                    <span>PDF</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Laporan Data Nasabah -->
    <div style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.35) 0%, rgba(5, 150, 105, 0.35) 100%); border: 2px solid rgba(16, 185, 129, 0.6); border-radius: 12px; padding: 20px; backdrop-filter: blur(10px);">
        <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 20px;">
            <div>
                <h3 style="margin: 0 0 4px 0; font-size: 16px; font-weight: 700; color: #000000;">Laporan Data Nasabah</h3>
                <p style="margin: 0; font-size: 13px; color: #000000; font-weight: 500;">Daftar lengkap nasabah</p>
            </div>
            <i class="lucide-users" style="width: 28px; height: 28px; color: #10b981; flex-shrink: 0;"></i>
        </div>

        <!-- Top Contributors -->
        <div style="background: rgba(16, 185, 129, 0.25); border-radius: 8px; padding: 15px; margin-bottom: 20px;">
            <h4 style="margin: 0 0 15px 0; font-size: 12px; font-weight: 700; color: #000000; text-transform: uppercase; letter-spacing: 0.5px;">Top Penabung</h4>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @forelse($topNasabah as $index => $nasabah)
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 8px; flex: 1;">
                        <span style="width: 24px; height: 24px; background: rgba(16, 185, 129, 0.5); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #ffffff; font-weight: 700;">{{ $index + 1 }}</span>
                        <span style="font-size: 13px; color: #000000; font-weight: 600;">{{ $nasabah['nama'] }}</span>
                    </div>
                    <span style="font-size: 13px; font-weight: 800; color: #000000;">{{ number_format($nasabah['berat'], 1, ',', '.') }} kg</span>
                </div>
                @empty
                <p style="color: #000000; font-weight: 600;">Tidak ada data</p>
                @endforelse
            </div>
        </div>

        <!-- Export Buttons -->
        <div>
            <h4 style="margin: 0 0 12px 0; font-size: 12px; font-weight: 700; color: #000000; text-transform: uppercase; letter-spacing: 0.5px;">Ekspor</h4>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="#" style="background-color: #28a745; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-weight: 600; font-size: 13px; transition: all 0.2s;">
                    <i class="lucide-file-spreadsheet" style="width: 16px; height: 16px;"></i>
                    <span>Excel</span>
                </a>
                <a href="#" style="background-color: #dc3545; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-weight: 600; font-size: 13px; transition: all 0.2s;">
                    <i class="lucide-file-text" style="width: 16px; height: 16px;"></i>
                    <span>PDF</span>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    a {
        cursor: pointer;
    }

    a:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    @media (max-width: 768px) {
        .page-header {
            margin-bottom: 20px;
        }

        .page-header h2 {
            font-size: 24px;
        }
    }
</style>

<script>
    // Handle periode change
    document.getElementById('periode').addEventListener('change', function() {
        const periode = this.value;
        window.location.href = '{{ url("/admin/laporan") }}?periode=' + periode;
    });
</script>
@endsection