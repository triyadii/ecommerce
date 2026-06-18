@extends('admin.layouts.app')

@section('content')
<div id="kt_app_toolbar" class="app-toolbar d-flex flex-stack py-4 py-lg-8">
	<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
		<h1 class="page-heading text-gray-900 fw-bold fs-3 my-0">Manajemen Penjualan</h1>
		<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
			<li class="breadcrumb-item text-muted"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a></li>
			<li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
			<li class="breadcrumb-item text-gray-900">Penjualan</li>
		</ul>
	</div>
	<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_tambah"><i class="ki-outline ki-plus fs-2"></i> Tambah Data</button>
</div>

<div id="kt_app_content" class="app-content flex-column-fluid">
	<div class="app-container container-xxl">
		@include('admin.partials.flash')
		<div class="card">
			<div class="card-header border-0 pt-6"><div class="card-title"><h3 class="fw-bold text-gray-900">Data Penjualan & Rating Produk</h3></div></div>
			<div class="card-body py-4">
				<div class="table-responsive">
					<table class="table align-middle table-row-dashed fs-6 gy-5">
						<thead><tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
							<th class="w-50px">No</th><th>Produk</th><th>Jumlah Terjual</th><th>Rating</th><th class="text-end w-150px">Aksi</th></tr></thead>
						<tbody class="text-gray-600 fw-semibold">
							@forelse($penjualans as $i => $pj)
							<tr>
								<td>{{ $penjualans->firstItem() + $i }}</td>
								<td class="text-gray-800 fw-bold">{{ $pj->produk?->nama_produk ?? '(produk dihapus)' }}</td>
								<td><span class="badge badge-light-primary fs-7">{{ number_format($pj->jumlah_terjual,0,',','.') }} terjual</span></td>
								<td><span class="text-warning fw-bold"><i class="ki-outline ki-star fs-5"></i> {{ number_format($pj->rate,1) }}</span></td>
								<td class="text-end">
									<button class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" title="Edit" data-bs-toggle="modal" data-bs-target="#modal_edit" onclick="editData({{ $pj->id }}, {{ $pj->jumlah_terjual }}, {{ $pj->rate }})"><i class="ki-outline ki-pencil fs-2"></i></button>
									<button class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" title="Hapus" data-bs-toggle="modal" data-bs-target="#modal_hapus" onclick="hapusData({{ $pj->id }}, '{{ addslashes($pj->produk?->nama_produk ?? "data") }}')"><i class="ki-outline ki-trash fs-2"></i></button>
								</td>
							</tr>
							@empty
							<tr><td colspan="5" class="text-center text-muted py-10">Belum ada data penjualan.</td></tr>
							@endforelse
						</tbody>
					</table>
				</div>
				<div class="d-flex justify-content-end mt-5">{{ $penjualans->links() }}</div>
			</div>
		</div>
	</div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modal_tambah" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered mw-550px"><div class="modal-content">
	<div class="modal-header"><h2 class="fw-bold">Tambah Data Penjualan</h2><div class="btn btn-icon btn-sm" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div></div>
	<form method="POST" action="{{ route('admin.penjualan.store') }}">@csrf
		<div class="modal-body px-5 py-8">
			<div class="fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Produk</label>
				<select name="produk_id" class="form-select form-select-solid" required>
					<option value="">- Pilih Produk -</option>
					@forelse($produkTersedia as $p)<option value="{{ $p->id }}">{{ $p->nama_produk }}</option>@empty<option disabled>Semua produk sudah punya data</option>@endforelse
				</select><div class="form-text">Hanya produk yang belum punya data penjualan.</div></div>
			<div class="row">
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Jumlah Terjual</label><input type="number" name="jumlah_terjual" min="0" value="0" class="form-control form-control-solid" required /></div>
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Rating (0-5)</label><input type="number" name="rate" min="0" max="5" step="0.1" value="5" class="form-control form-control-solid" required /></div>
			</div>
		</div>
		<div class="modal-footer flex-center"><button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
	</form>
</div></div></div>

{{-- Modal Edit --}}
<div class="modal fade" id="modal_edit" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered mw-550px"><div class="modal-content">
	<div class="modal-header"><h2 class="fw-bold">Edit Data Penjualan</h2><div class="btn btn-icon btn-sm" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div></div>
	<form method="POST" id="form_edit" action="">@csrf @method('PUT')
		<div class="modal-body px-5 py-8"><div class="row">
			<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Jumlah Terjual</label><input type="number" name="jumlah_terjual" id="e_jumlah" min="0" class="form-control form-control-solid" required /></div>
			<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Rating (0-5)</label><input type="number" name="rate" id="e_rate" min="0" max="5" step="0.1" class="form-control form-control-solid" required /></div>
		</div></div>
		<div class="modal-footer flex-center"><button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
	</form>
</div></div></div>

{{-- Modal Hapus --}}
<div class="modal fade" id="modal_hapus" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered mw-500px"><div class="modal-content">
	<div class="modal-header"><h2 class="fw-bold">Konfirmasi Hapus</h2><div class="btn btn-icon btn-sm" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div></div>
	<div class="modal-body text-center py-10"><i class="ki-outline ki-trash fs-5tx text-danger mb-5 d-block"></i><p class="fs-5 text-gray-700 mb-1">Hapus data penjualan untuk</p><p class="fs-4 fw-bold text-gray-900" id="hapus_label">-</p></div>
	<div class="modal-footer flex-center"><button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button>
		<form method="POST" id="form_hapus" action="">@csrf @method('DELETE')<button type="submit" class="btn btn-danger">Hapus</button></form></div>
</div></div></div>
@endsection

@section('scripts')
<script>
function editData(id, jumlah, rate) {
	document.getElementById('form_edit').action = '{{ url("admin/penjualan") }}/' + id;
	document.getElementById('e_jumlah').value = jumlah;
	document.getElementById('e_rate').value = rate;
}
function hapusData(id, nama) {
	document.getElementById('form_hapus').action = '{{ url("admin/penjualan") }}/' + id;
	document.getElementById('hapus_label').textContent = nama;
}
</script>
@endsection
