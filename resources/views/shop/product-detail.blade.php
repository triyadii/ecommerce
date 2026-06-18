@extends('shop.layouts.app')

@section('title', $produk->nama_produk . ' - ' . ($konten?->nama_toko ?? 'Nacos Meal'))
@section('nav_shop', 'text-primary font-bold border-b-2 border-primary pb-1')

@section('content')
@php
	$rate    = (float) ($produk->penjualan?->rate ?? 0);
	$terjual = (int) ($produk->penjualan?->jumlah_terjual ?? 0);
	$full    = floor($rate);
	$half    = ($rate - $full) >= 0.5;
@endphp
<main class="max-w-[1280px] mx-auto px-4 md:px-margin-desktop py-lg lg:py-xl">
	{{-- Breadcrumb --}}
	<nav class="flex mb-8 text-label-sm font-label-sm text-on-surface-variant gap-2 items-center">
		<a class="hover:text-primary" href="{{ route('home') }}">Home</a>
		<span class="material-symbols-outlined text-[14px]">chevron_right</span>
		<a class="hover:text-primary" href="{{ route('catalog') }}">{{ $produk->jenis?->nama_jenis ?? 'Produk' }}</a>
		<span class="material-symbols-outlined text-[14px]">chevron_right</span>
		<span class="text-primary font-bold">{{ $produk->nama_produk }}</span>
	</nav>

	{{-- Product Hero --}}
	<div class="grid grid-cols-1 lg:grid-cols-2 gap-xl items-start">
		{{-- Image --}}
		<div class="space-y-4">
			<div class="aspect-square bg-surface-container rounded-3xl overflow-hidden shadow-sm">
				@if ($produk->gambar_url)
					<img class="w-full h-full object-cover transition-transform duration-500 hover:scale-105" alt="{{ $produk->nama_produk }}" src="{{ $produk->gambar_url }}" />
				@else
					<div class="w-full h-full flex items-center justify-center text-outline"><span class="material-symbols-outlined text-8xl">image</span></div>
				@endif
			</div>
			@if ($produk->gambar_url)
				<div class="grid grid-cols-4 gap-4">
					<div class="aspect-square bg-surface-container rounded-xl overflow-hidden cursor-pointer ring-2 ring-primary">
						<img class="w-full h-full object-cover" alt="{{ $produk->nama_produk }}" src="{{ $produk->gambar_url }}" />
					</div>
				</div>
			@endif
		</div>

		{{-- Details --}}
		<div class="flex flex-col gap-6">
			<div>
				<div class="flex gap-2 mb-2">
					@if ($produk->jenis)
						<span class="bg-primary-container text-on-primary-container px-3 py-1 rounded-full text-label-sm font-label-bold">{{ $produk->jenis->nama_jenis }}</span>
					@endif
					@if ($produk->varian)
						<span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-label-sm font-label-bold">{{ $produk->varian->nama_varian }}</span>
					@endif
				</div>
				<h1 class="font-headline-xl text-headline-xl text-on-surface">{{ $produk->nama_produk }}</h1>
				<div class="flex items-center gap-2 mt-2">
					<div class="flex text-primary">
						@for ($i = 1; $i <= 5; $i++)
							@if ($i <= $full)
								<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
							@elseif ($half && $i == $full + 1)
								<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star_half</span>
							@else
								<span class="material-symbols-outlined">star</span>
							@endif
						@endfor
					</div>
					<span class="text-on-surface-variant text-body-md font-body-md">({{ number_format($terjual, 0, ',', '.') }} Terjual)</span>
				</div>
			</div>

			<div class="flex items-baseline gap-4">
				<span class="text-primary font-headline-xl text-headline-xl">{{ $produk->harga_rupiah }}</span>
			</div>

			<div class="space-y-4">
				<p class="text-on-surface-variant text-body-lg font-body-lg leading-relaxed">{{ $produk->keterangan }}</p>
				<ul class="space-y-2">
					<li class="flex items-center gap-2 text-on-surface text-body-md"><span class="material-symbols-outlined text-primary">check_circle</span> Tekstur super renyah &amp; tidak keras</li>
					<li class="flex items-center gap-2 text-on-surface text-body-md"><span class="material-symbols-outlined text-primary">check_circle</span> Bumbu melimpah &amp; daun jeruk segar</li>
					<li class="flex items-center gap-2 text-on-surface text-body-md"><span class="material-symbols-outlined text-primary">verified</span> 100% Halal &amp; Tanpa Pengawet</li>
				</ul>
			</div>

			{{-- Varian --}}
			<div class="space-y-3">
				<label class="font-label-bold text-label-bold text-on-surface">Pilih Varian Rasa:</label>
				<div class="flex gap-3 flex-wrap">
					@foreach ($varians as $v)
						@php $target = $varianTargets[$v->id] ?? null; @endphp
						@if ($v->id == $produk->varian_id)
							<button type="button" aria-current="true" class="flex-1 py-3 px-4 border rounded-xl text-on-surface font-label-bold text-label-bold border-primary bg-primary-fixed active:scale-95">{{ $v->nama_varian }}</button>
						@elseif ($target)
							<a href="{{ route('product', $target) }}" class="flex-1 text-center py-3 px-4 border rounded-xl text-on-surface font-label-bold text-label-bold border-outline-variant hover:border-primary transition-all active:scale-95">{{ $v->nama_varian }}</a>
						@else
							<button type="button" disabled title="Varian ini belum tersedia untuk {{ $produk->jenis?->nama_jenis }}" class="flex-1 py-3 px-4 border rounded-xl font-label-bold text-label-bold border-outline-variant text-on-surface-variant opacity-40 cursor-not-allowed">{{ $v->nama_varian }}</button>
						@endif
					@endforeach
				</div>
			</div>

			{{-- Jenis (mengikuti produk, tidak bisa diganti) --}}
			@if ($produk->jenis)
			<div class="space-y-3">
				<label class="font-label-bold text-label-bold text-on-surface">Jenis:</label>
				<div class="flex gap-3 flex-wrap">
					<span class="inline-flex items-center gap-2 py-3 px-6 border rounded-xl text-on-surface font-label-bold text-label-bold border-primary bg-primary-fixed">
						<span class="material-symbols-outlined text-[18px]">category</span>{{ $produk->jenis->nama_jenis }}
					</span>
				</div>
			</div>
			@endif

			{{-- Qty & CTA --}}
			<form method="POST" action="{{ route('keranjang.add', $produk) }}" class="flex flex-col sm:flex-row gap-4 mt-4">
				@csrf
				<div class="flex items-center border border-outline-variant rounded-xl p-1 bg-surface-container-low min-w-[140px] justify-between">
					<button type="button" class="w-10 h-10 flex items-center justify-center hover:bg-surface-container rounded-lg text-primary transition-colors" onclick="this.parentNode.querySelector('input').stepDown()"><span class="material-symbols-outlined">remove</span></button>
					<input name="jumlah" class="w-12 bg-transparent border-none text-center font-label-bold text-on-surface focus:ring-0" min="1" type="number" value="1" />
					<button type="button" class="w-10 h-10 flex items-center justify-center hover:bg-surface-container rounded-lg text-primary transition-colors" onclick="this.parentNode.querySelector('input').stepUp()"><span class="material-symbols-outlined">add</span></button>
				</div>
				<button type="submit" class="flex-[2] bg-primary-container text-on-primary-container py-4 px-8 rounded-xl font-label-bold text-label-bold flex items-center justify-center gap-2 hover:scale-[1.02] transition-transform shadow-[0_10px_20px_rgba(245,166,35,0.15)] active:scale-95">
					<span class="material-symbols-outlined">shopping_cart</span> Tambah ke Keranjang
				</button>
				<button type="submit" name="action" value="checkout" class="flex-1 bg-primary text-on-primary py-4 px-8 rounded-xl font-label-bold text-label-bold hover:scale-[1.02] transition-transform active:scale-95 text-center">Beli Sekarang</button>
			</form>

			<div class="flex items-center gap-6 pt-6 border-t border-outline-variant">
				<div class="flex items-center gap-2"><span class="material-symbols-outlined text-on-surface-variant">local_shipping</span><span class="text-label-sm font-label-sm text-on-surface-variant">Kirim Seluruh Indonesia</span></div>
				<div class="flex items-center gap-2"><span class="material-symbols-outlined text-on-surface-variant">verified_user</span><span class="text-label-sm font-label-sm text-on-surface-variant">Keamanan Terjamin</span></div>
			</div>
		</div>
	</div>

	{{-- Related --}}
	@if ($related->isNotEmpty())
	<section class="mt-xl">
		<h2 class="font-headline-lg text-headline-lg text-on-surface mb-8">Rekomendasi Lainnya</h2>
		<div class="grid grid-cols-2 md:grid-cols-4 gap-gutter">
			@foreach ($related as $r)
				<div class="group flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden hover:shadow-lg transition-all duration-300">
					<a href="{{ route('product', $r) }}" class="aspect-square overflow-hidden bg-surface-container block">
						@if ($r->gambar_url)
							<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="{{ $r->nama_produk }}" src="{{ $r->gambar_url }}" />
						@else
							<div class="w-full h-full flex items-center justify-center text-outline"><span class="material-symbols-outlined text-5xl">image</span></div>
						@endif
					</a>
					<div class="p-4 flex flex-col gap-2">
						<p class="text-label-sm font-label-sm text-on-surface-variant">{{ $r->jenis?->nama_jenis }}</p>
						<a href="{{ route('product', $r) }}"><h3 class="font-label-bold text-label-bold text-on-surface group-hover:text-primary transition-colors">{{ $r->nama_produk }}</h3></a>
						<p class="text-primary font-label-bold text-label-bold">{{ $r->harga_rupiah }}</p>
						<a href="{{ route('product', $r) }}" class="mt-2 w-full border border-primary text-primary py-2 rounded-lg font-label-bold text-label-sm hover:bg-primary hover:text-white transition-colors text-center">Lihat</a>
					</div>
				</div>
			@endforeach
		</div>
	</section>
	@endif
</main>
@endsection
