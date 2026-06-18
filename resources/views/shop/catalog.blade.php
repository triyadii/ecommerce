@extends('shop.layouts.app')

@section('title', ($konten?->nama_toko ?? 'Nacos Meal') . ' - Katalog')
@section('nav_shop', 'text-primary font-bold border-b-2 border-primary pb-1')

@section('styles')
<style>
	.card-shadow { box-shadow: 0 20px 40px -10px rgba(131, 85, 0, 0.08); }
	.active-filter { background-color: #f5a623; color: #ffffff; }
</style>
@endsection

@section('content')
<main class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop py-lg">
	{{-- Hero / Banner --}}
	<section class="relative rounded-3xl overflow-hidden mb-xl bg-primary-container h-[400px] flex items-center">
		<div class="absolute inset-0 opacity-20">
			<div class="grid grid-cols-6 h-full gap-4 rotate-12 scale-150">
				<div class="bg-secondary-container rounded-xl"></div>
				<div class="bg-primary rounded-xl"></div>
				<div class="bg-secondary-container rounded-xl"></div>
				<div class="bg-primary rounded-xl"></div>
				<div class="bg-secondary-container rounded-xl"></div>
				<div class="bg-primary rounded-xl"></div>
			</div>
		</div>
		<div class="relative z-10 px-md md:px-xl grid md:grid-cols-2 gap-md items-center">
			<div>
				<h1 class="font-headline-xl text-headline-xl text-on-primary-container mb-sm">{{ $konten?->judul ?? 'DIJAMIN NAGIH TERUS!!' }}</h1>
				<p class="font-body-lg text-body-lg text-on-primary-container/80 mb-md">{{ $konten?->sub_judul ?? 'Sensasi pedas daun jeruk yang bikin lidah bergoyang. Pesan sekarang sebelum kehabisan!' }}</p>
				<div class="flex gap-sm">
					<a href="#produk" class="bg-primary text-on-primary px-xl py-4 rounded-xl font-label-bold text-label-bold hover:scale-[1.02] transition-transform shadow-lg">Belanja Sekarang</a>
					<div class="flex items-center gap-2 bg-white/20 backdrop-blur-md px-md py-4 rounded-xl">
						<span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">verified</span>
						<span class="font-label-bold text-on-primary-container">100% Halal Certified</span>
					</div>
				</div>
			</div>
			<div class="hidden md:block relative">
				<img class="w-full h-[350px] object-cover rounded-2xl shadow-2xl rotate-3" alt="Aneka snack {{ $konten?->nama_toko ?? 'Nacos Meal' }}" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCGhRlJznCmG6wJpBkegUdx3Kyd8fpz7xTct1rmeVA44yBoyzu5C-SvaMOWFlXz78EjmergkY3WDHt56vcTS01LZ21IA4lF7TXrpDlBOWHMgSe4US74-LFINXDwWV4KqdltAbL5HMUoKCVf6vEusAQHC1KklXFV7z9wCistZFAsPdBnEWCM-Ii8MoxSxF_ShjEtiZDYT5Ql86ARz9_B3ttR92ni2qgwo729xzkLo-8lA0DamZr2nk58A7mro5e35g4TIMufjb9CfH4" />
			</div>
		</div>
	</section>

	{{-- Filters --}}
	<section class="mb-lg" id="produk">
		<div class="flex flex-col md:flex-row justify-between items-end gap-md">
			<div class="w-full md:w-auto">
				<h2 class="font-headline-lg text-headline-lg mb-sm">Our Snack Collection</h2>
				<div class="flex gap-sm overflow-x-auto pb-2 no-scrollbar" data-filters>
					<button class="active-filter px-md py-2 rounded-full border border-primary font-label-bold text-label-bold whitespace-nowrap transition-all" data-jenis="all">All Snacks</button>
					@foreach ($jenis as $j)
						<button class="bg-surface-container-low hover:bg-surface-container px-md py-2 rounded-full border border-outline-variant font-label-bold text-label-bold whitespace-nowrap transition-all" data-jenis="{{ $j->id }}">{{ $j->nama_jenis }}</button>
					@endforeach
				</div>
			</div>
			<div class="w-full md:w-auto">
				<div class="flex items-center gap-2 bg-surface-container px-4 py-2 rounded-xl">
					<span class="material-symbols-outlined text-tertiary">tune</span>
					<span class="font-label-bold text-on-surface-variant">Varian Rasa:</span>
					<select class="bg-transparent border-none focus:ring-0 font-body-md text-on-surface">
						@foreach ($varians as $v)
							<option>{{ $v->nama_varian }}</option>
						@endforeach
					</select>
				</div>
			</div>
		</div>
	</section>

	{{-- Product Grid --}}
	<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter mb-xl">
		@forelse ($produks as $p)
			<div class="group bg-surface-container-lowest rounded-3xl p-4 card-shadow border border-surface-container hover:scale-[1.02] transition-all duration-300" data-jenis="{{ $p->jenis_id }}">
				<a href="{{ route('product', $p) }}" class="relative aspect-square mb-sm bg-surface-container-low rounded-2xl overflow-hidden block">
					@if ($p->gambar_url)
						<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="{{ $p->nama_produk }}" src="{{ $p->gambar_url }}" />
					@else
						<div class="w-full h-full flex items-center justify-center text-outline">
							<span class="material-symbols-outlined text-6xl">image</span>
						</div>
					@endif
					@if ($p->jenis)
						<div class="absolute top-3 left-3">
							<span class="bg-primary/10 text-primary px-3 py-1 rounded-full font-label-bold text-[10px] backdrop-blur-sm uppercase">{{ $p->jenis->nama_jenis }}</span>
						</div>
					@endif
				</a>
				<a href="{{ route('product', $p) }}" class="block">
					<h3 class="font-headline-lg-mobile text-headline-lg-mobile mb-xs hover:text-primary transition-colors">{{ $p->nama_produk }}</h3>
				</a>
				<p class="text-on-surface-variant font-body-md mb-md">{{ $p->keterangan }}</p>
				<div class="flex items-center justify-between">
					<span class="text-primary font-headline-lg">{{ $p->harga_rupiah }}</span>
					<form method="POST" action="{{ route('keranjang.add', $p) }}">
						@csrf
						<button type="submit" class="bg-primary-container text-on-primary-container w-10 h-10 flex items-center justify-center rounded-xl hover:scale-95 transition-all shadow-sm" title="Tambah ke keranjang">
							<span class="material-symbols-outlined">add_shopping_cart</span>
						</button>
					</form>
				</div>
			</div>
		@empty
			<div class="col-span-full text-center py-xl text-on-surface-variant">
				<span class="material-symbols-outlined text-6xl mb-2">inventory_2</span>
				<p class="font-body-lg">Belum ada produk.</p>
			</div>
		@endforelse
	</section>
</main>
@endsection

@section('scripts')
<script>
	// Filter produk berdasarkan jenis
	const filterWrap = document.querySelector('[data-filters]');
	if (filterWrap) {
		const cards = document.querySelectorAll('[data-jenis]:not(button)');
		filterWrap.querySelectorAll('button').forEach(btn => {
			btn.addEventListener('click', () => {
				filterWrap.querySelectorAll('button').forEach(b => {
					b.classList.remove('active-filter', 'border-primary');
					b.classList.add('bg-surface-container-low', 'border-outline-variant');
				});
				btn.classList.add('active-filter', 'border-primary');
				btn.classList.remove('bg-surface-container-low', 'border-outline-variant');

				const jenis = btn.dataset.jenis;
				cards.forEach(card => {
					card.style.display = (jenis === 'all' || card.dataset.jenis === jenis) ? '' : 'none';
				});
			});
		});
	}
</script>
@endsection
