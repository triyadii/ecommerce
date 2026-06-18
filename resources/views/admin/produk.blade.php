@extends('admin.layouts.app')

@section('content')
<div id="kt_app_toolbar" class="app-toolbar d-flex flex-stack py-4 py-lg-8">
	<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
		<h1 class="page-heading text-gray-900 fw-bold fs-3 my-0">Manajemen Produk</h1>
		<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
			<li class="breadcrumb-item text-muted"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a></li>
			<li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
			<li class="breadcrumb-item text-gray-900">Produk</li>
		</ul>
	</div>
	<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_tambah"><i class="ki-outline ki-plus fs-2"></i> Tambah Produk</button>
</div>

<div id="kt_app_content" class="app-content flex-column-fluid">
	<div class="app-container container-xxl">
		@include('admin.partials.flash')
		<div class="card">
			<div class="card-header border-0 pt-6"><div class="card-title"><h3 class="fw-bold text-gray-900">Daftar Produk</h3></div></div>
			<div class="card-body py-4">
				<div class="table-responsive">
					<table class="table align-middle table-row-dashed fs-6 gy-5">
						<thead><tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
							<th class="w-50px">No</th><th>Produk</th><th>Jenis</th><th>Varian</th><th>Harga</th><th class="text-end w-150px">Aksi</th></tr></thead>
						<tbody class="text-gray-600 fw-semibold">
							@forelse($produks as $i => $p)
							<tr>
								<td>{{ $produks->firstItem() + $i }}</td>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-40px me-3 overflow-hidden bg-light-primary rounded">
											@if($p->gambar_url)<img src="{{ $p->gambar_url }}" class="w-100 h-100" style="object-fit:cover" alt="" />
											@else<span class="symbol-label fs-3 text-primary">{{ strtoupper(substr($p->nama_produk,0,1)) }}</span>@endif
										</div>
										<span class="text-gray-800 fw-bold">{{ $p->nama_produk }}</span>
									</div>
								</td>
								<td><span class="badge badge-light-info">{{ $p->jenis?->nama_jenis ?? '-' }}</span></td>
								<td><span class="badge badge-light-warning">{{ $p->varian?->nama_varian ?? '-' }}</span></td>
								<td class="text-gray-800 fw-bold">{{ $p->harga_rupiah }}</td>
								<td class="text-end">
									<button class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" title="Edit" data-bs-toggle="modal" data-bs-target="#modal_edit"
										onclick='editData(@json($p))'><i class="ki-outline ki-pencil fs-2"></i></button>
									<button class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" title="Hapus" data-bs-toggle="modal" data-bs-target="#modal_hapus"
										onclick="hapusData({{ $p->id }}, '{{ addslashes($p->nama_produk) }}')"><i class="ki-outline ki-trash fs-2"></i></button>
								</td>
							</tr>
							@empty
							<tr><td colspan="6" class="text-center text-muted py-10">Belum ada produk.</td></tr>
							@endforelse
						</tbody>
					</table>
				</div>
				<div class="d-flex justify-content-end mt-5">{{ $produks->links() }}</div>
			</div>
		</div>
	</div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modal_tambah" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered mw-650px"><div class="modal-content">
	<div class="modal-header"><h2 class="fw-bold">Tambah Produk</h2><div class="btn btn-icon btn-sm" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div></div>
	<form method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data">@csrf
		<div class="modal-body px-5 py-8">
			<div class="fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Nama Produk</label><input type="text" name="nama_produk" class="form-control form-control-solid" required /></div>
			<div class="row">
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Harga (Rp)</label><input type="number" name="harga" min="0" class="form-control form-control-solid" required /></div>
				<div class="col-md-6 fv-row mb-5"><label class="fw-semibold fs-6 mb-2">Gambar Produk</label><input type="file" name="gambar" accept="image/*" class="form-control form-control-solid" /><div class="form-text">JPG/PNG/WEBP, maks 2MB.</div></div>
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Jenis</label><select name="jenis_id" class="form-select form-select-solid" required><option value="">- Pilih -</option>@foreach($jenis as $j)<option value="{{ $j->id }}">{{ $j->nama_jenis }}</option>@endforeach</select></div>
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Varian</label><select name="varian_id" class="form-select form-select-solid" required><option value="">- Pilih -</option>@foreach($varians as $v)<option value="{{ $v->id }}">{{ $v->nama_varian }}</option>@endforeach</select></div>
			</div>
			<div class="fv-row"><label class="fw-semibold fs-6 mb-2">Keterangan</label><textarea name="keterangan" rows="3" class="form-control form-control-solid"></textarea></div>
		</div>
		<div class="modal-footer flex-center"><button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
	</form>
</div></div></div>

{{-- Modal Edit --}}
<div class="modal fade" id="modal_edit" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered mw-650px"><div class="modal-content">
	<div class="modal-header"><h2 class="fw-bold">Edit Produk</h2><div class="btn btn-icon btn-sm" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div></div>
	<form method="POST" id="form_edit" action="" enctype="multipart/form-data">@csrf @method('PUT')
		<div class="modal-body px-5 py-8">
			<div class="fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Nama Produk</label><input type="text" name="nama_produk" id="e_nama" class="form-control form-control-solid" required /></div>
			<div class="row">
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Harga (Rp)</label><input type="number" name="harga" id="e_harga" min="0" class="form-control form-control-solid" required /></div>
				<div class="col-md-6 fv-row mb-5"><label class="fw-semibold fs-6 mb-2">Gambar Produk</label><div class="d-flex align-items-center gap-3"><img id="e_gambar_preview" src="" alt="" class="rounded border" style="width:40px;height:40px;object-fit:cover;display:none" /><input type="file" name="gambar" accept="image/*" class="form-control form-control-solid" /></div><div class="form-text">Kosongkan jika tidak ingin mengubah gambar.</div></div>
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Jenis</label><select name="jenis_id" id="e_jenis" class="form-select form-select-solid" required>@foreach($jenis as $j)<option value="{{ $j->id }}">{{ $j->nama_jenis }}</option>@endforeach</select></div>
				<div class="col-md-6 fv-row mb-5"><label class="required fw-semibold fs-6 mb-2">Varian</label><select name="varian_id" id="e_varian" class="form-select form-select-solid" required>@foreach($varians as $v)<option value="{{ $v->id }}">{{ $v->nama_varian }}</option>@endforeach</select></div>
			</div>
			<div class="fv-row"><label class="fw-semibold fs-6 mb-2">Keterangan</label><textarea name="keterangan" id="e_keterangan" rows="3" class="form-control form-control-solid"></textarea></div>
		</div>
		<div class="modal-footer flex-center"><button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
	</form>
</div></div></div>

{{-- Modal Hapus --}}
<div class="modal fade" id="modal_hapus" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered mw-500px"><div class="modal-content">
	<div class="modal-header"><h2 class="fw-bold">Konfirmasi Hapus</h2><div class="btn btn-icon btn-sm" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div></div>
	<div class="modal-body text-center py-10"><i class="ki-outline ki-trash fs-5tx text-danger mb-5 d-block"></i><p class="fs-5 text-gray-700 mb-1">Yakin ingin menghapus produk</p><p class="fs-4 fw-bold text-gray-900" id="hapus_label">-</p></div>
	<div class="modal-footer flex-center"><button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button>
		<form method="POST" id="form_hapus" action="">@csrf @method('DELETE')<button type="submit" class="btn btn-danger">Hapus</button></form></div>
</div></div></div>
@endsection

@section('scripts')
<script>
function editData(p) {
	document.getElementById('form_edit').action = '{{ url("admin/produk") }}/' + p.id;
	document.getElementById('e_nama').value = p.nama_produk;
	document.getElementById('e_harga').value = parseInt(p.harga);
	const gp = document.getElementById('e_gambar_preview');
	if (p.gambar_url) { gp.src = p.gambar_url; gp.style.display = ''; } else { gp.style.display = 'none'; }
	document.getElementById('e_jenis').value = p.jenis_id;
	document.getElementById('e_varian').value = p.varian_id;
	document.getElementById('e_keterangan').value = p.keterangan || '';
}
function hapusData(id, nama) {
	document.getElementById('form_hapus').action = '{{ url("admin/produk") }}/' + id;
	document.getElementById('hapus_label').textContent = nama;
}
</script>
@endsection
