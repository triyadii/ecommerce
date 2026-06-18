@extends('admin.layouts.app')

@section('content')
<div id="kt_app_toolbar" class="app-toolbar d-flex flex-stack py-4 py-lg-8">
	<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
		<h1 class="page-heading text-gray-900 fw-bold fs-3 my-0">Manajemen Pelanggan</h1>
		<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
			<li class="breadcrumb-item text-muted"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a></li>
			<li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
			<li class="breadcrumb-item text-gray-900">Pelanggan</li>
		</ul>
	</div>
	<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_tambah"><i class="ki-outline ki-plus fs-2"></i> Tambah Pelanggan</button>
</div>

<div id="kt_app_content" class="app-content flex-column-fluid">
	<div class="app-container container-xxl">
		@include('admin.partials.flash')
		<div class="card">
			<div class="card-header border-0 pt-6"><div class="card-title"><h3 class="fw-bold text-gray-900">Daftar Pelanggan</h3></div></div>
			<div class="card-body py-4">
				<div class="table-responsive">
					<table class="table align-middle table-row-dashed fs-6 gy-5">
						<thead><tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
							<th class="w-50px">No</th><th>Nama</th><th>Telepon</th><th>Kota</th><th>Status</th><th class="text-end w-150px">Aksi</th></tr></thead>
						<tbody class="text-gray-600 fw-semibold">
							@forelse($pelanggans as $i => $pl)
							<tr>
								<td>{{ $pelanggans->firstItem() + $i }}</td>
								<td class="text-gray-800 fw-bold">{{ $pl->nama_pelanggan }}</td>
								<td>{{ $pl->nomor_telepon }}</td>
								<td>{{ $pl->kota }}</td>
								<td>@if($pl->status)<span class="badge badge-light-success">Aktif</span>@else<span class="badge badge-light-danger">Tidak Aktif</span>@endif</td>
								<td class="text-end">
									<button class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" title="Edit" data-bs-toggle="modal" data-bs-target="#modal_edit" onclick='editData(@json($pl))'><i class="ki-outline ki-pencil fs-2"></i></button>
									<form method="POST" action="{{ route('admin.pelanggan.activate', $pl) }}" class="d-inline">@csrf @method('PATCH')
										<button type="submit" class="btn btn-icon btn-sm btn-bg-light me-1 {{ $pl->status ? 'btn-active-color-warning' : 'btn-active-color-success' }}" title="{{ $pl->status ? 'Nonaktifkan' : 'Aktifkan' }}"><i class="ki-outline {{ $pl->status ? 'ki-lock-2' : 'ki-check-circle' }} fs-2"></i></button>
									</form>
									<button class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" title="Hapus" data-bs-toggle="modal" data-bs-target="#modal_hapus" onclick="hapusData({{ $pl->id }}, '{{ addslashes($pl->nama_pelanggan) }}')"><i class="ki-outline ki-trash fs-2"></i></button>
								</td>
							</tr>
							@empty
							<tr><td colspan="6" class="text-center text-muted py-10">Belum ada pelanggan.</td></tr>
							@endforelse
						</tbody>
					</table>
				</div>
				<div class="d-flex justify-content-end mt-5">{{ $pelanggans->links() }}</div>
			</div>
		</div>
	</div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modal_tambah" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered mw-650px"><div class="modal-content">
	<div class="modal-header"><h2 class="fw-bold">Tambah Pelanggan</h2><div class="btn btn-icon btn-sm" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div></div>
	<form method="POST" action="{{ route('admin.pelanggan.store') }}">@csrf
		<div class="modal-body px-5 py-8">
			<div class="fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Nama Pelanggan</label><input type="text" name="nama_pelanggan" class="form-control form-control-solid" required /></div>
			<div class="row">
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Nomor Telepon</label><input type="text" name="nomor_telepon" class="form-control form-control-solid" required /></div>
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Kota</label><input type="text" name="kota" class="form-control form-control-solid" required /></div>
			</div>
			<div class="fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Alamat Lengkap</label><textarea name="alamat_lengkap" rows="2" class="form-control form-control-solid" required></textarea></div>
			<div class="row">
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Password</label><input type="password" name="password" class="form-control form-control-solid" placeholder="Min. 6 karakter" required /></div>
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Status</label><select name="status" class="form-select form-select-solid"><option value="1">Aktif</option><option value="0">Tidak Aktif</option></select></div>
			</div>
		</div>
		<div class="modal-footer flex-center"><button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
	</form>
</div></div></div>

{{-- Modal Edit --}}
<div class="modal fade" id="modal_edit" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered mw-650px"><div class="modal-content">
	<div class="modal-header"><h2 class="fw-bold">Edit Pelanggan</h2><div class="btn btn-icon btn-sm" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div></div>
	<form method="POST" id="form_edit" action="">@csrf @method('PUT')
		<div class="modal-body px-5 py-8">
			<div class="fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Nama Pelanggan</label><input type="text" name="nama_pelanggan" id="e_nama" class="form-control form-control-solid" required /></div>
			<div class="row">
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Nomor Telepon</label><input type="text" name="nomor_telepon" id="e_telepon" class="form-control form-control-solid" required /></div>
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Kota</label><input type="text" name="kota" id="e_kota" class="form-control form-control-solid" required /></div>
			</div>
			<div class="fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Alamat Lengkap</label><textarea name="alamat_lengkap" id="e_alamat" rows="2" class="form-control form-control-solid" required></textarea></div>
			<div class="row">
				<div class="col-md-6 fv-row mb-5"><label class="fw-semibold fs-6 mb-2">Password <span class="text-muted fs-7">(kosongkan jika tetap)</span></label><input type="password" name="password" class="form-control form-control-solid" /></div>
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Status</label><select name="status" id="e_status" class="form-select form-select-solid"><option value="1">Aktif</option><option value="0">Tidak Aktif</option></select></div>
			</div>
		</div>
		<div class="modal-footer flex-center"><button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
	</form>
</div></div></div>

{{-- Modal Hapus --}}
<div class="modal fade" id="modal_hapus" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered mw-500px"><div class="modal-content">
	<div class="modal-header"><h2 class="fw-bold">Konfirmasi Hapus</h2><div class="btn btn-icon btn-sm" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div></div>
	<div class="modal-body text-center py-10"><i class="ki-outline ki-trash fs-5tx text-danger mb-5 d-block"></i><p class="fs-5 text-gray-700 mb-1">Yakin ingin menghapus pelanggan</p><p class="fs-4 fw-bold text-gray-900" id="hapus_label">-</p></div>
	<div class="modal-footer flex-center"><button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button>
		<form method="POST" id="form_hapus" action="">@csrf @method('DELETE')<button type="submit" class="btn btn-danger">Hapus</button></form></div>
</div></div></div>
@endsection

@section('scripts')
<script>
function editData(p) {
	document.getElementById('form_edit').action = '{{ url("admin/pelanggan") }}/' + p.id;
	document.getElementById('e_nama').value = p.nama_pelanggan;
	document.getElementById('e_telepon').value = p.nomor_telepon;
	document.getElementById('e_kota').value = p.kota;
	document.getElementById('e_alamat').value = p.alamat_lengkap;
	document.getElementById('e_status').value = p.status ? 1 : 0;
}
function hapusData(id, nama) {
	document.getElementById('form_hapus').action = '{{ url("admin/pelanggan") }}/' + id;
	document.getElementById('hapus_label').textContent = nama;
}
</script>
@endsection
