@if(session('success'))
<div class="alert alert-success d-flex align-items-center p-5 mb-6">
	<i class="ki-outline ki-shield-tick fs-2hx text-success me-4"></i>
	<div class="d-flex flex-column flex-grow-1"><span>{{ session('success') }}</span></div>
	<button type="button" class="btn btn-icon ms-auto" data-bs-dismiss="alert"><i class="ki-outline ki-cross fs-1 text-success"></i></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger d-flex align-items-center p-5 mb-6">
	<i class="ki-outline ki-information-5 fs-2hx text-danger me-4"></i>
	<div class="d-flex flex-column flex-grow-1"><span>{{ session('error') }}</span></div>
	<button type="button" class="btn btn-icon ms-auto" data-bs-dismiss="alert"><i class="ki-outline ki-cross fs-1 text-danger"></i></button>
</div>
@endif
@if($errors->any())
<div class="alert alert-danger d-flex align-items-center p-5 mb-6">
	<i class="ki-outline ki-information-5 fs-2hx text-danger me-4"></i>
	<div class="d-flex flex-column flex-grow-1">@foreach($errors->all() as $e)<span>{{ $e }}</span>@endforeach</div>
	<button type="button" class="btn btn-icon ms-auto" data-bs-dismiss="alert"><i class="ki-outline ki-cross fs-1 text-danger"></i></button>
</div>
@endif
