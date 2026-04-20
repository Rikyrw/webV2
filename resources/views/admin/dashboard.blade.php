@extends('layouts.app')

@section('content')
<div class="admin-dashboard">
	<div style="display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap">
		<div style="flex:1 1 240px;min-width:240px;display:grid;gap:16px;">
			<div style="background:linear-gradient(180deg,#fff 0,#f8fffb 100%);padding:18px;border-radius:12px;box-shadow:0 8px 30px rgba(16,24,40,0.06)">
				<div style="font-size:13px;color:#64748b">Nasabah Terdaftar</div>
				<div style="font-size:26px;font-weight:800;color:#0f172a">{{ number_format($nasabahCount ?? 0,0,',','.') }}</div>
			</div>

			<div style="background:linear-gradient(180deg,#fff 0,#fffef6 100%);padding:18px;border-radius:12px;box-shadow:0 8px 30px rgba(16,24,40,0.06)">
				<div style="font-size:13px;color:#64748b">Total Sampah Hari Ini</div>
				<div style="font-size:22px;font-weight:700;color:#0f172a">{{ number_format($totalSampahToday ?? 0,2,',','.') }} kg</div>
			</div>

			<div style="background:linear-gradient(180deg,#fff 0,#f8fbff 100%);padding:18px;border-radius:12px;box-shadow:0 8px 30px rgba(16,24,40,0.06)">
				<div style="font-size:13px;color:#64748b">Pendapatan Bulan Ini</div>
				<div style="font-size:22px;font-weight:700;color:#0f172a">Rp {{ number_format($pendapatanThisMonth ?? 0,0,',','.') }}</div>
			</div>

			<div style="background:linear-gradient(180deg,#fff 0,#f7fff4 100%);padding:18px;border-radius:12px;box-shadow:0 8px 30px rgba(16,24,40,0.06)">
				<div style="font-size:13px;color:#64748b">Total Saldo Nasabah</div>
				<div style="font-size:20px;font-weight:700;color:#0f172a">Rp {{ number_format($totalSaldo ?? 0,0,',','.') }}</div>
			</div>
		</div>

		<div style="flex:2 1 560px;min-width:300px;display:flex;flex-direction:column;gap:16px;">
			<div style="background:#fff;padding:18px;border-radius:12px;box-shadow:0 10px 40px rgba(16,24,40,0.06)">
				<div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
					<div>
						<h2 style="margin:0;font-size:18px">Grafik Sampah (7 Hari)</h2>
						<p style="margin:4px 0 0;color:#64748b;font-size:13px">Total kg per hari selama 7 hari terakhir</p>
					</div>
					<div style="font-size:13px;color:#64748b">Realtime</div>
				</div>
				<canvas id="lineChart" height="120" style="margin-top:12px"></canvas>
			</div>

			<div style="display:flex;gap:16px;">
				<div style="flex:1;background:#fff;padding:18px;border-radius:12px;box-shadow:0 10px 40px rgba(16,24,40,0.06)">
					<h3 style="margin:0 0 8px;font-size:16px">Komposisi Sampah (30 Hari)</h3>
					<canvas id="pieChart" height="120"></canvas>
				</div>

				<div style="width:320px;background:#fff;padding:18px;border-radius:12px;box-shadow:0 10px 40px rgba(16,24,40,0.06)">
					<h3 style="margin:0 0 8px;font-size:16px">Nasabah Paling Aktif</h3>
					<div style="max-height:240px;overflow:auto">
						<table style="width:100%;border-collapse:collapse;font-size:14px">
							<thead style="color:#64748b;font-size:13px">
								<tr><th style="text-align:left;padding:6px 0">#</th><th style="text-align:left">Nama</th><th style="text-align:right">Saldo</th></tr>
							</thead>
							<tbody>
								@forelse($topNasabah as $i => $u)
									<tr style="border-top:1px solid #eef2f6">
										<td style="padding:8px 0">{{ $i+1 }}</td>
										<td style="padding:8px 0">{{ $u['nama_nasabah'] ?? '—' }}</td>
										<td style="padding:8px 0;text-align:right">Rp {{ number_format((float)($u['saldo'] ?? 0),0,',','.') }}</td>
									</tr>
								@empty
									<tr><td colspan="3" style="padding:8px 0">Data tidak tersedia</td></tr>
								@endforelse
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Charts data -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
	const lineLabels = {!! json_encode($lineLabels ?? []) !!};
	const lineData = {!! json_encode($lineData ?? []) !!};
	const pieLabels = {!! json_encode($pieLabels ?? []) !!};
	const pieData = {!! json_encode($pieData ?? []) !!};

	try {
		const ctxLine = document.getElementById('lineChart').getContext('2d');
		new Chart(ctxLine, {
			type: 'line',
			data: { labels: lineLabels, datasets: [{ label: 'Kg', data: lineData, borderColor: '#34d399', backgroundColor: 'rgba(52,211,153,0.12)', tension: 0.3, fill:true }] },
			options: { responsive:true, plugins:{legend:{display:false}} }
		});

		const ctxPie = document.getElementById('pieChart').getContext('2d');
		new Chart(ctxPie, { type:'pie', data:{ labels: pieLabels, datasets:[{ data: pieData, backgroundColor:['#34d399','#60a5fa','#f97316','#f43f5e','#a78bfa','#f59e0b'] }] }, options:{responsive:true} });
	} catch(e){ console.error(e); }
</script>

@endsection

