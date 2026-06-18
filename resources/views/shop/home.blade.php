@extends('shop.layouts.app')

@section('title', 'Nacos Meal - Camilan Nagih Terus!!')
@section('nav_shop', 'text-primary font-bold border-b-2 border-primary pb-1')

@section('styles')
<style>
	.squishy-hover:hover { transform: scale(1.02); box-shadow: 0 20px 25px -5px rgba(245, 166, 35, 0.15); }
</style>
@endsection

@section('content')
<main>
	{{-- Hero Section --}}
	<section class="relative w-full min-h-[819px] flex flex-col md:flex-row items-center px-margin-mobile md:px-margin-desktop py-xl bg-surface-bright overflow-hidden">
		<div class="absolute top-0 right-0 w-1/2 h-full bg-primary-container/10 -skew-x-12 translate-x-1/4 z-0"></div>
		<div class="relative z-10 w-full md:w-1/2 flex flex-col items-start gap-md">
			<div class="inline-flex items-center gap-xs px-3 py-1 bg-secondary-container/10 text-secondary rounded-full">
				<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">local_fire_department</span>
				<span class="font-label-bold text-label-sm uppercase tracking-wider">Camilan Terfavorit</span>
			</div>
			<h1 class="font-headline-xl text-headline-xl text-on-surface max-w-lg">{{ $konten?->judul ?? 'Camilan Nagih Terus!!' }} 🌶️</h1>
			<p class="font-body-lg text-body-lg text-on-surface-variant max-w-md">{{ $konten?->sub_judul ?? 'Rasakan sensasi renyah dan bumbu melimpah dari camilan premium kami. Dijamin bikin nggak bisa berhenti ngunyah!' }}</p>
			<div class="flex flex-wrap gap-md mt-4">
				<a href="{{ route('catalog') }}" class="bg-primary text-on-primary px-xl py-md rounded-xl font-label-bold text-label-bold squishy-hover transition-all duration-300 active:scale-95 flex items-center gap-sm">
					Shop Now
					<span class="material-symbols-outlined">arrow_forward</span>
				</a>
				<a href="{{ route('catalog') }}" class="border-2 border-outline text-on-surface px-xl py-md rounded-xl font-label-bold text-label-bold hover:bg-surface-container transition-all active:scale-95">
					Lihat Menu
				</a>
			</div>
		</div>
		<div class="relative z-10 w-full md:w-1/2 mt-xl md:mt-0 flex justify-center">
			<div class="relative w-full max-w-md aspect-square bg-primary-container rounded-[2rem] rotate-3 overflow-visible shadow-2xl">
				<img class="absolute -inset-4 w-[110%] h-[110%] object-contain -rotate-3 hover:rotate-0 transition-transform duration-500 drop-shadow-2xl" alt="{{ $konten?->nama_toko ?? 'Nacos Meal' }}" src="{{ $konten?->hero_url ?? 'https://lh3.googleusercontent.com/aida-public/AB6AXuAcMGSuaE4W7MIQAChQTOYt2dtD0o2oLCjYDVcxATtlWp1SLjY7Gnx2xMgt7066OKKj0zkF8pqwuNvfehX1B9K5Oaa6fsQMVUO7Rr-x8UkM5jw4p8pgP6UwzfCoa13v1gvT8L1f1i5a9pXzrTKFd-FH8VeID-Iih5dcTlFqcGN-POGWZB2kaa8dnVTV28XY0Mq58uII1YL0Nuf4KLHeVXEOBND49c9TjmB5J-YcDeTdqVVBzOKRjGyews9_JJrDYRbexib7K32xqOE' }}" />
			</div>
		</div>
	</section>

	{{-- Bento Grid Categories --}}
	<section class="px-margin-mobile md:px-margin-desktop py-xl bg-surface">
		<div class="flex flex-col md:flex-row justify-between items-end mb-lg gap-md">
			<div class="flex flex-col gap-xs">
				<h2 class="font-headline-lg text-headline-lg text-on-surface">Koleksi Rasa Kami</h2>
				<p class="font-body-md text-body-md text-on-surface-variant">Pilih varian favoritmu, mulai dari yang pedas nampol sampai manis legit.</p>
			</div>
			<a href="{{ route('catalog') }}" class="text-primary font-label-bold text-label-bold flex items-center gap-xs hover:underline decoration-2 underline-offset-4">
				Lihat Semua Varian <span class="material-symbols-outlined">arrow_outward</span>
			</a>
		</div>
		<div class="grid grid-cols-1 md:grid-cols-12 grid-rows-2 gap-gutter min-h-[600px]">
			{{-- Large Card: Basreng --}}
			<a href="{{ route('product') }}" class="md:col-span-8 md:row-span-2 relative group overflow-hidden rounded-[2rem] bg-surface-container-low border border-outline-variant/30 flex flex-col">
				<div class="p-md md:p-lg relative z-20 flex flex-col justify-between h-full">
					<div>
						<span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-label-sm font-label-bold mb-sm inline-block">Best Seller</span>
						<h3 class="font-headline-lg text-headline-lg text-on-surface">Basreng &amp; Makaroni</h3>
						<p class="font-body-md text-on-surface-variant mt-xs max-w-xs">Tersedia dalam kemasan 1kg, 1/2kg, 1/4kg, dan Toples Cantik.</p>
					</div>
					<div class="flex gap-sm mt-md">
						<span class="flex items-center gap-xs px-3 py-1 bg-surface-bright rounded-full text-label-sm font-label-bold text-secondary">
							<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">eco</span> Daun Jeruk
						</span>
						<span class="flex items-center gap-xs px-3 py-1 bg-surface-bright rounded-full text-label-sm font-label-bold text-primary">
							<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">restaurant_menu</span> Balado
						</span>
					</div>
				</div>
				<img class="absolute top-0 right-0 w-2/3 h-full object-cover z-10 group-hover:scale-110 transition-transform duration-700 opacity-80 md:opacity-100" alt="Basreng pedas" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB9xh4ZeoN0IJw_GJlNieS-7Hvq5dnTXOsE2HdIyGYzAz5w2fjls41dDz1Wdl_jN8t38-amuaB4x4GcJ--JXUlcAFT1mbDUBlzlEg3YYxBPIvQVr6TKKjat6CGvz7Jko2czPxzx8zdsg_IKHvdongISNQq50QLdde7TJFPSonkiAps_awciduKAhvptec3bTTC0cKuSXcNtzyWjOf-2T9BB54FphRIhlAYh5fcylrafU4sQrxD7Xjfkqt9O47PtLiZEkRTmiFxHvSA" />
			</a>
			{{-- Small Card: Cookies --}}
			<a href="{{ route('catalog') }}" class="md:col-span-4 md:row-span-1 relative group overflow-hidden rounded-[2rem] bg-tertiary-container/20 border border-outline-variant/30 p-lg">
				<div class="relative z-20">
					<h3 class="font-headline-lg text-headline-lg text-on-tertiary-container">Cookies (PO)</h3>
					<p class="font-body-md text-on-tertiary-fixed-variant">Choco Peanut yang lumer di mulut.</p>
					<div class="mt-md font-label-bold text-primary text-headline-lg">Mulai 30k</div>
				</div>
				<span class="absolute bottom-4 right-4 material-symbols-outlined text-tertiary-container text-6xl opacity-50 group-hover:rotate-12 transition-transform">cookie</span>
			</a>
			{{-- Small Card: Promo --}}
			<div class="md:col-span-4 md:row-span-1 relative group overflow-hidden rounded-[2rem] bg-primary-container p-lg flex flex-col justify-center items-center text-center">
				<div class="absolute -top-4 -right-4 w-24 h-24 bg-white/20 rounded-full blur-xl animate-pulse"></div>
				<h3 class="font-headline-lg text-headline-lg text-on-primary-container mb-xs">Beli Banyak Lebih Hemat!</h3>
				<p class="font-body-md text-on-primary-container/80">Ambil kemasan 1kg sekarang juga.</p>
				<a href="{{ route('catalog') }}" class="mt-md bg-on-primary-container text-primary-container px-lg py-sm rounded-full font-label-bold text-label-bold hover:bg-white hover:text-primary transition-colors">
					Lihat Paket Hemat
				</a>
			</div>
		</div>
	</section>

	{{-- Why Choose Us --}}
	<section class="px-margin-mobile md:px-margin-desktop py-xl bg-surface-container-low border-y border-outline-variant/20">
		<div class="text-center mb-lg">
			<h2 class="font-headline-lg text-headline-lg text-on-surface">Kenapa Nacos Meal?</h2>
		</div>
		<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter">
			<div class="flex flex-col items-center text-center gap-sm p-md bg-surface-bright rounded-2xl shadow-sm hover:shadow-md transition-shadow">
				<div class="w-16 h-16 rounded-full bg-secondary-container/10 flex items-center justify-center text-secondary">
					<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">verified</span>
				</div>
				<h4 class="font-label-bold text-label-bold text-on-surface">100% Halal</h4>
				<p class="font-body-md text-label-sm text-on-surface-variant">Terjamin kualitas dan kehalalannya untuk semua keluarga.</p>
			</div>
			<div class="flex flex-col items-center text-center gap-sm p-md bg-surface-bright rounded-2xl shadow-sm hover:shadow-md transition-shadow">
				<div class="w-16 h-16 rounded-full bg-primary-container/10 flex items-center justify-center text-primary">
					<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">restaurant</span>
				</div>
				<h4 class="font-label-bold text-label-bold text-on-surface">Bumbu Berlimpah</h4>
				<p class="font-body-md text-label-sm text-on-surface-variant">Diracik dengan resep rahasia yang bumbunya nempel banget.</p>
			</div>
			<div class="flex flex-col items-center text-center gap-sm p-md bg-surface-bright rounded-2xl shadow-sm hover:shadow-md transition-shadow">
				<div class="w-16 h-16 rounded-full bg-tertiary-container/10 flex items-center justify-center text-tertiary">
					<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
				</div>
				<h4 class="font-label-bold text-label-bold text-on-surface">Kemasan Premium</h4>
				<p class="font-body-md text-label-sm text-on-surface-variant">Tersedia toples cantik dan pouch zipper kedap udara.</p>
			</div>
			<div class="flex flex-col items-center text-center gap-sm p-md bg-surface-bright rounded-2xl shadow-sm hover:shadow-md transition-shadow">
				<div class="w-16 h-16 rounded-full bg-primary-container/10 flex items-center justify-center text-primary">
					<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">local_shipping</span>
				</div>
				<h4 class="font-label-bold text-label-bold text-on-surface">Pengiriman Aman</h4>
				<p class="font-body-md text-label-sm text-on-surface-variant">Dilengkapi bubble wrap tebal biar snack tetap kriuk.</p>
			</div>
		</div>
	</section>

	{{-- Testimonials --}}
	<section class="px-margin-mobile md:px-margin-desktop py-xl overflow-hidden bg-surface">
		<div class="flex flex-col items-center gap-lg">
			<div class="text-center">
				<h2 class="font-headline-lg text-headline-lg text-on-surface">Apa Kata Mereka?</h2>
				<p class="font-body-md text-on-surface-variant mt-xs">Ribuan orang sudah ketagihan!</p>
			</div>
			<div class="flex gap-md w-full overflow-x-auto pb-lg snap-x no-scrollbar">
				<div class="flex-none w-full md:w-[400px] snap-center bg-surface-bright border border-outline-variant/30 p-lg rounded-3xl relative">
					<div class="absolute -top-4 -left-2 text-primary-container opacity-20"><span class="material-symbols-outlined text-6xl">format_quote</span></div>
					<p class="font-body-md italic text-on-surface mb-md">"Basrengnya juara banget! Bumbu daun jeruknya kerasa banget dan pedasnya pas. Nggak nyangka bakal senagih ini!"</p>
					<div class="flex items-center gap-sm">
						<div class="w-12 h-12 rounded-full bg-primary-fixed"></div>
						<div>
							<div class="font-label-bold text-on-surface">Siska P.</div>
							<div class="text-secondary text-sm flex">
								<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
								<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
								<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
								<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
								<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
							</div>
						</div>
					</div>
				</div>
				<div class="flex-none w-full md:w-[400px] snap-center bg-surface-bright border border-outline-variant/30 p-lg rounded-3xl relative">
					<div class="absolute -top-4 -left-2 text-primary-container opacity-20"><span class="material-symbols-outlined text-6xl">format_quote</span></div>
					<p class="font-body-md italic text-on-surface mb-md">"Cookiesnya melting banget pas dimakan. Choco peanutnya berasa premium. Pas banget buat teman ngopi sore-sore."</p>
					<div class="flex items-center gap-sm">
						<div class="w-12 h-12 rounded-full bg-secondary-fixed"></div>
						<div>
							<div class="font-label-bold text-on-surface">Andra Wijaya</div>
							<div class="text-secondary text-sm flex">
								<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
								<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
								<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
								<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
								<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	{{-- Newsletter / CTA --}}
	<section class="px-margin-mobile md:px-margin-desktop py-xl">
		<div class="bg-inverse-surface text-inverse-on-surface rounded-[3rem] p-lg md:p-xl flex flex-col md:flex-row items-center justify-between gap-lg overflow-hidden relative">
			<div class="absolute inset-0 bg-primary/10 pointer-events-none"></div>
			<div class="relative z-10 flex flex-col gap-sm">
				<h2 class="font-headline-lg text-headline-xl">Dapatkan Promo <span class="text-primary-fixed-dim">Menarik!</span></h2>
				<p class="font-body-md text-surface-variant max-w-sm">Daftar sekarang untuk info varian baru dan diskon khusus setiap bulan.</p>
			</div>
			<div class="relative z-10 w-full md:w-auto">
				<form class="flex flex-col sm:flex-row gap-sm w-full">
					<input class="bg-surface-variant/10 border-outline rounded-xl px-lg py-md text-white focus:ring-2 focus:ring-primary w-full md:w-80 outline-none transition-all" placeholder="Email kamu..." type="email" />
					<button class="bg-primary text-white px-xl py-md rounded-xl font-label-bold hover:bg-primary-container hover:text-on-primary-container transition-all squishy-hover">Berlangganan</button>
				</form>
			</div>
		</div>
	</section>
</main>
@endsection
