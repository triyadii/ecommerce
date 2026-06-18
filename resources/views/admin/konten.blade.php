@extends('admin.layouts.app')

@section('content')
<div id="kt_app_toolbar" class="app-toolbar d-flex flex-stack py-4 py-lg-8">
	<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
		<h1 class="page-heading text-gray-900 fw-bold fs-3 my-0">Konten Toko</h1>
		<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
			<li class="breadcrumb-item text-muted"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a></li>
			<li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
			<li class="breadcrumb-item text-gray-900">Konten Toko</li>
		</ul>
	</div>
</div>

<div id="kt_app_content" class="app-content flex-column-fluid">
	<div class="app-container container-xxl">
		@include('admin.partials.flash')

		<form method="POST" action="{{ route('admin.konten.update') }}" enctype="multipart/form-data">
			@csrf @method('PUT')
			<div class="row g-7">
				<div class="col-lg-7">
					<div class="card mb-7">
						<div class="card-header"><div class="card-title"><h3 class="fw-bold">Informasi Toko</h3></div></div>
						<div class="card-body">
							<div class="fv-row mb-7">
								<label class="fw-semibold fs-6 mb-2">Logo Toko</label>
								<div class="d-flex align-items-center gap-4">
									<div class="bg-light rounded border d-flex align-items-center justify-content-center overflow-hidden" style="width:56px;height:56px;flex:0 0 auto">
										@if($konten->logo_url)
											<img id="logo_preview" src="{{ $konten->logo_url }}" alt="Logo" style="width:100%;height:100%;object-fit:contain" />
										@else
											<img id="logo_preview" src="" alt="" style="width:100%;height:100%;object-fit:contain;display:none" />
											<span id="logo_placeholder" class="fs-2 fw-bold text-primary">{{ strtoupper(substr($konten->nama_toko ?? 'N', 0, 1)) }}</span>
										@endif
									</div>
									<div class="flex-grow-1">
										<input type="file" name="logo" accept="image/*" class="form-control form-control-solid" onchange="previewLogo(this)" />
										<div class="form-text">Format JPG/PNG/WEBP/SVG, maks 2MB. Kosongkan jika tidak ingin mengubah.</div>
									</div>
								</div>
							</div>
							<div class="fv-row mb-7">
								<label class="required fw-semibold fs-6 mb-2">Nama Toko</label>
								<input type="text" name="nama_toko" class="form-control form-control-solid" value="{{ old('nama_toko', $konten->nama_toko) }}" required />
							</div>
							<div class="fv-row mb-7">
								<label class="required fw-semibold fs-6 mb-2">Judul Hero <span class="text-muted fs-7">(maks 100)</span></label>
								<input type="text" name="judul" maxlength="100" class="form-control form-control-solid" value="{{ old('judul', $konten->judul) }}" required />
							</div>
							<div class="fv-row mb-7">
								<label class="required fw-semibold fs-6 mb-2">Sub Judul Hero <span class="text-muted fs-7">(maks 255)</span></label>
								<textarea name="sub_judul" maxlength="255" rows="3" class="form-control form-control-solid" required>{{ old('sub_judul', $konten->sub_judul) }}</textarea>
							</div>
							<div class="fv-row mb-2">
								<label class="fw-semibold fs-6 mb-2">Gambar Hero</label>
								<div class="d-flex align-items-center gap-4">
									<div class="rounded border bg-light overflow-hidden d-flex align-items-center justify-content-center" style="width:84px;height:52px;flex:0 0 auto">
										<img id="hero_preview" src="{{ $konten->hero_url ?? '' }}" alt="" style="width:100%;height:100%;object-fit:cover;{{ $konten->hero_url ? '' : 'display:none' }}" />
										<span id="hero_placeholder" class="text-muted" style="{{ $konten->hero_url ? 'display:none' : '' }}"><i class="ki-outline ki-picture fs-2"></i></span>
									</div>
									<div class="flex-grow-1">
										<input type="file" name="gambar_hero" accept="image/*" class="form-control form-control-solid" onchange="previewHero(this)" />
										<div class="form-text">JPG/PNG/WEBP, maks 4MB. Kosongkan jika tidak diubah.</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="card mb-7">
						<div class="card-header"><div class="card-title"><h3 class="fw-bold">Kontak & Sosial Media</h3></div></div>
						<div class="card-body">
							<div class="fv-row mb-7">
								<label class="fw-semibold fs-6 mb-2">Email</label>
								<input type="email" name="email" class="form-control form-control-solid" value="{{ old('email', $konten->email) }}" />
							</div>
							<div class="fv-row mb-7">
								<label class="fw-semibold fs-6 mb-2">Lokasi (link Maps)</label>
								<input type="text" name="lokasi" class="form-control form-control-solid" placeholder="https://maps.google.com/..." value="{{ old('lokasi', $konten->lokasi) }}" />
							</div>
							<div class="row">
								<div class="col-md-6 fv-row mb-7"><label class="fw-semibold fs-6 mb-2">Instagram</label><input type="text" name="instagram" class="form-control form-control-solid" value="{{ old('instagram', $konten->instagram) }}" /></div>
								<div class="col-md-6 fv-row mb-7"><label class="fw-semibold fs-6 mb-2">TikTok</label><input type="text" name="tiktok" class="form-control form-control-solid" value="{{ old('tiktok', $konten->tiktok) }}" /></div>
								<div class="col-md-6 fv-row mb-7"><label class="fw-semibold fs-6 mb-2">YouTube</label><input type="text" name="youtube" class="form-control form-control-solid" value="{{ old('youtube', $konten->youtube) }}" /></div>
								<div class="col-md-6 fv-row mb-7"><label class="fw-semibold fs-6 mb-2">X / Twitter</label><input type="text" name="x" class="form-control form-control-solid" value="{{ old('x', $konten->x) }}" /></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="d-flex justify-content-end">
				<button type="submit" class="btn btn-primary"><i class="ki-outline ki-check fs-2"></i> Simpan Perubahan</button>
			</div>
		</form>
	</div>
</div>
@endsection

@section('scripts')
<script>
function previewLogo(input) {
	if (!input.files || !input.files[0]) return;
	const img = document.getElementById('logo_preview');
	const ph  = document.getElementById('logo_placeholder');
	img.src = URL.createObjectURL(input.files[0]);
	img.style.display = '';
	if (ph) ph.style.display = 'none';
}
function previewHero(input) {
	if (!input.files || !input.files[0]) return;
	const img = document.getElementById('hero_preview');
	const ph  = document.getElementById('hero_placeholder');
	img.src = URL.createObjectURL(input.files[0]);
	img.style.display = '';
	if (ph) ph.style.display = 'none';
}
</script>
@endsection
