@extends('admin.layouts.app')

@section('content')
<div id="kt_app_toolbar" class="app-toolbar d-flex flex-stack py-4 py-lg-8">
	<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
		<h1 class="page-heading text-gray-900 fw-bold fs-3 my-0">Manajemen Pesanan</h1>
		<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
			<li class="breadcrumb-item text-muted"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a></li>
			<li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
			<li class="breadcrumb-item text-gray-900">Pesanan</li>
		</ul>
	</div>
</div>

<div id="kt_app_content" class="app-content flex-column-fluid">
	<div class="app-container container-xxl">
		@include('admin.partials.flash')
		<div class="card">
			<div class="card-header border-0 pt-6"><div class="card-title"><h3 class="fw-bold text-gray-900">Daftar Pesanan</h3></div></div>
			<div class="card-body py-4">
				<div class="table-responsive">
					<table class="table align-middle table-row-dashed fs-6 gy-5">
						<thead><tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
							<th class="w-50px">#</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Bayar</th><th class="w-150px">Status</th><th>Tanggal</th><th class="text-end w-120px">Aksi</th></tr></thead>
						<tbody class="text-gray-600 fw-semibold">
							@forelse($pesanans as $p)
							<tr>
								<td class="fw-bold text-gray-800">#{{ $p->id }}</td>
								<td><div class="d-flex flex-column"><span class="text-gray-800 fw-bold">{{ $p->nama }}</span><span class="text-muted fs-7">{{ $p->nomor_telepon }} · {{ $p->kota }}</span></div></td>
								<td><span class="badge badge-light-primary">{{ $p->items_count }} item</span></td>
								<td class="fw-bold text-gray-800">Rp {{ number_format($p->total,0,',','.') }}</td>
								<td>{{ $p->metode_pembayaran === 'transfer' ? 'Transfer' : 'E-Wallet' }}</td>
								<td>
									<form method="POST" action="{{ route('admin.pesanan.status', $p) }}">@csrf @method('PATCH')
										<select name="status" class="form-select form-select-sm form-select-solid" onchange="this.form.submit()">
											@foreach(['pending'=>'Pending','dibayar'=>'Dibayar','dikirim'=>'Dikirim','selesai'=>'Selesai','batal'=>'Batal'] as $key=>$lbl)
												<option value="{{ $key }}" {{ $p->status===$key?'selected':'' }}>{{ $lbl }}</option>
											@endforeach
										</select>
									</form>
								</td>
								<td class="text-muted">{{ $p->created_at->format('d/m/Y H:i') }}</td>
								<td class="text-end">
									<button class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" title="Detail" data-bs-toggle="modal" data-bs-target="#modal_detail" onclick="lihatDetail({{ $p->id }})"><i class="ki-outline ki-eye fs-2"></i></button>
									<button class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" title="Hapus" data-bs-toggle="modal" data-bs-target="#modal_hapus" onclick="hapusData({{ $p->id }})"><i class="ki-outline ki-trash fs-2"></i></button>
								</td>
							</tr>
							@empty
							<tr><td colspan="8" class="text-center text-muted py-10">Belum ada pesanan.</td></tr>
							@endforelse
						</tbody>
					</table>
				</div>
				<div class="d-flex justify-content-end mt-5">{{ $pesanans->links() }}</div>
			</div>
		</div>
	</div>
</div>

{{-- Modal Detail --}}
<div class="modal fade" id="modal_detail" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered mw-650px"><div class="modal-content">
	<div class="modal-header"><h2 class="fw-bold">Detail Pesanan <span id="d_id" class="text-primary"></span></h2><div class="btn btn-icon btn-sm" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div></div>
	<div class="modal-body px-8 py-8">
		<div class="row mb-6">
			<div class="col-6"><div class="text-muted fs-7">Pelanggan</div><div class="fw-bold fs-6" id="d_nama"></div></div>
			<div class="col-6"><div class="text-muted fs-7">Telepon</div><div class="fw-bold fs-6" id="d_telp"></div></div>
		</div>
		<div class="mb-6"><div class="text-muted fs-7">Alamat</div><div class="fw-semibold" id="d_alamat"></div></div>
		<div class="table-responsive"><table class="table table-row-bordered align-middle">
			<thead><tr class="fw-bold text-muted fs-7 text-uppercase"><th>Produk</th><th class="text-center">Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
			<tbody id="d_items" class="fw-semibold"></tbody>
		</table></div>
		<div class="d-flex flex-column align-items-end gap-1 mt-4">
			<div><span class="text-muted me-3">Subtotal</span><span class="fw-bold" id="d_subtotal"></span></div>
			<div><span class="text-muted me-3">Ongkir</span><span class="fw-bold" id="d_ongkir"></span></div>
			<div class="fs-4"><span class="text-muted me-3">Total</span><span class="fw-bolder text-primary" id="d_total"></span></div>
		</div>
	</div>
</div></div></div>

{{-- Modal Hapus --}}
<div class="modal fade" id="modal_hapus" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered mw-500px"><div class="modal-content">
	<div class="modal-header"><h2 class="fw-bold">Konfirmasi Hapus</h2><div class="btn btn-icon btn-sm" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div></div>
	<div class="modal-body text-center py-10"><i class="ki-outline ki-trash fs-5tx text-danger mb-5 d-block"></i><p class="fs-5 text-gray-700">Yakin ingin menghapus pesanan ini?</p></div>
	<div class="modal-footer flex-center"><button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button>
		<form method="POST" id="form_hapus" action="">@csrf @method('DELETE')<button type="submit" class="btn btn-danger">Hapus</button></form></div>
</div></div></div>
@endsection

@section('scripts')
<script>
const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
function lihatDetail(id) {
	fetch('{{ url("admin/pesanan") }}/' + id)
		.then(r => r.json())
		.then(p => {
			document.getElementById('d_id').textContent = '#' + p.id;
			document.getElementById('d_nama').textContent = p.nama;
			document.getElementById('d_telp').textContent = p.nomor_telepon;
			document.getElementById('d_alamat').textContent = p.alamat_lengkap + ', ' + p.kota;
			document.getElementById('d_subtotal').textContent = rupiah(p.subtotal);
			document.getElementById('d_ongkir').textContent = rupiah(p.ongkir);
			document.getElementById('d_total').textContent = rupiah(p.total);
			document.getElementById('d_items').innerHTML = (p.items || []).map(it =>
				`<tr><td>${it.nama_produk}</td><td class="text-center">${it.jumlah}</td><td class="text-end">${rupiah(it.harga)}</td><td class="text-end">${rupiah(it.subtotal)}</td></tr>`
			).join('');
		});
}
function hapusData(id) {
	document.getElementById('form_hapus').action = '{{ url("admin/pesanan") }}/' + id;
}
</script>
@endsection
