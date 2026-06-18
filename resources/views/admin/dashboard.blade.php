@extends('admin.layouts.app')

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
	<div class="app-container container-xxl">

		{{-- Greeting --}}
		<div class="card mb-8" style="background: linear-gradient(135deg, #1e1e2d 0%, #835500 100%); border: none;">
			<div class="card-body py-12 px-10 d-flex align-items-center justify-content-between flex-wrap gap-6">
				<div>
					<p class="text-white opacity-75 fs-6 fw-semibold mb-2">Selamat datang kembali,</p>
					<h1 class="text-white fw-bolder fs-2x mb-3" style="line-height:1.2;">{{ auth()->user()?->name ?? 'Administrator' }}</h1>
					<p class="text-white opacity-75 fs-6 mb-0"><i class="ki-outline ki-calendar fs-5 me-1 text-white opacity-75"></i><span id="greeting_date"></span></p>
				</div>
				<div class="text-center d-none d-md-block"><i class="ki-outline ki-shop fs-5tx opacity-10 text-white"></i></div>
			</div>
		</div>

		{{-- Stat cards --}}
		<div class="row g-5 g-xl-8 mb-8">
			<div class="col-sm-6 col-xl-3">
				<a href="{{ route('admin.produk') }}" class="card bg-light-primary hoverable h-100">
					<div class="card-body"><i class="ki-outline ki-handcart fs-3x text-primary"></i>
						<div class="text-primary fw-bold fs-2x mt-3">{{ $stats['produk'] }}</div>
						<div class="fw-semibold text-gray-600">Total Produk</div></div>
				</a>
			</div>
			<div class="col-sm-6 col-xl-3">
				<a href="{{ route('admin.pesanan') }}" class="card bg-light-warning hoverable h-100">
					<div class="card-body"><i class="ki-outline ki-basket fs-3x text-warning"></i>
						<div class="text-warning fw-bold fs-2x mt-3">{{ $stats['pesanan'] }}</div>
						<div class="fw-semibold text-gray-600">Total Pesanan <span class="badge badge-light-danger ms-1">{{ $stats['pesanan_baru'] }} baru</span></div></div>
				</a>
			</div>
			<div class="col-sm-6 col-xl-3">
				<a href="{{ route('admin.pelanggan') }}" class="card bg-light-success hoverable h-100">
					<div class="card-body"><i class="ki-outline ki-profile-user fs-3x text-success"></i>
						<div class="text-success fw-bold fs-2x mt-3">{{ $stats['pelanggan'] }}</div>
						<div class="fw-semibold text-gray-600">Total Pelanggan</div></div>
				</a>
			</div>
			<div class="col-sm-6 col-xl-3">
				<div class="card bg-light-info h-100">
					<div class="card-body"><i class="ki-outline ki-dollar fs-3x text-info"></i>
						<div class="text-info fw-bold fs-3 mt-3">Rp {{ number_format($stats['pendapatan'], 0, ',', '.') }}</div>
						<div class="fw-semibold text-gray-600">Pendapatan (dibayar+)</div></div>
				</div>
			</div>
		</div>

		{{-- Recent orders --}}
		<div class="card">
			<div class="card-header border-0 pt-6"><div class="card-title"><h3 class="fw-bold text-gray-900">Pesanan Terbaru</h3></div>
				<div class="card-toolbar"><a href="{{ route('admin.pesanan') }}" class="btn btn-sm btn-light-primary">Lihat Semua</a></div></div>
			<div class="card-body py-4">
				<div class="table-responsive">
					<table class="table align-middle table-row-dashed fs-6 gy-4">
						<thead><tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
							<th>#</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
						<tbody class="text-gray-700 fw-semibold">
							@forelse($pesananTerbaru as $p)
							<tr>
								<td class="fw-bold">#{{ $p->id }}</td>
								<td>{{ $p->nama }}</td>
								<td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
								<td><span class="badge badge-light-{{ ['pending'=>'warning','dibayar'=>'info','dikirim'=>'primary','selesai'=>'success','batal'=>'danger'][$p->status] ?? 'secondary' }}">{{ ucfirst($p->status) }}</span></td>
								<td>{{ $p->created_at->format('d M Y H:i') }}</td>
							</tr>
							@empty
							<tr><td colspan="5" class="text-center text-muted py-10">Belum ada pesanan.</td></tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection

@section('scripts')
<script>
	document.getElementById('greeting_date').textContent =
		new Date().toLocaleDateString('id-ID', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
</script>
@endsection
