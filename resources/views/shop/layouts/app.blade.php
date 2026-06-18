<!DOCTYPE html>
<html class="light scroll-smooth" lang="id">
<head>
	<meta charset="utf-8" />
	<meta content="width=device-width, initial-scale=1.0" name="viewport" />
	<title>@yield('title', 'Nacos Meal')</title>
	@if($konten?->logo_url)
		<link rel="icon" href="{{ $konten->logo_url }}" />
		<link rel="shortcut icon" href="{{ $konten->logo_url }}" />
	@endif

	<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&family=Be+Vietnam+Pro:wght@400;500;700&display=swap" rel="stylesheet" />
	<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

	<script id="tailwind-config">
		tailwind.config = {
			darkMode: "class",
			theme: {
				extend: {
					"colors": {
						"surface-bright": "#fcf9f8",
						"surface-tint": "#835500",
						"inverse-on-surface": "#f3f0f0",
						"primary-fixed-dim": "#ffb955",
						"on-error-container": "#93000a",
						"tertiary": "#625f50",
						"surface-container-low": "#f6f3f2",
						"on-tertiary-fixed-variant": "#4a4739",
						"on-tertiary": "#ffffff",
						"primary-container": "#f5a623",
						"on-surface-variant": "#524534",
						"surface": "#fcf9f8",
						"primary": "#835500",
						"on-surface": "#1b1c1c",
						"surface-container-lowest": "#ffffff",
						"on-secondary-container": "#fffbff",
						"background": "#fcf9f8",
						"on-secondary-fixed-variant": "#93000f",
						"primary-fixed": "#ffddb4",
						"inverse-surface": "#303030",
						"surface-container": "#f0eded",
						"outline": "#857462",
						"secondary": "#bb0017",
						"on-primary-container": "#644000",
						"error": "#ba1a1a",
						"secondary-container": "#e41d27",
						"outline-variant": "#d7c3ae",
						"secondary-fixed": "#ffdad6",
						"surface-container-highest": "#e4e2e1",
						"secondary-fixed-dim": "#ffb3ac",
						"on-background": "#1b1c1c",
						"surface-container-high": "#eae7e7",
						"on-primary": "#ffffff",
						"on-tertiary-fixed": "#1e1c11",
						"on-tertiary-container": "#4a473a",
						"surface-dim": "#dcd9d9",
						"on-error": "#ffffff",
						"tertiary-fixed": "#e8e2d0",
						"inverse-primary": "#ffb955",
						"on-secondary-fixed": "#410003",
						"surface-variant": "#e4e2e1",
						"on-primary-fixed": "#291800",
						"on-secondary": "#ffffff",
						"tertiary-fixed-dim": "#ccc6b5",
						"error-container": "#ffdad6",
						"on-primary-fixed-variant": "#633f00",
						"tertiary-container": "#bbb6a5"
					},
					"borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
					"spacing": {
						"sm": "12px", "xs": "4px", "lg": "48px", "margin-mobile": "16px",
						"gutter": "20px", "margin-desktop": "64px", "base": "8px", "xl": "80px", "md": "24px"
					},
					"fontFamily": {
						"body-md": ["Be Vietnam Pro"], "headline-xl": ["Plus Jakarta Sans"],
						"label-bold": ["Plus Jakarta Sans"], "body-lg": ["Be Vietnam Pro"],
						"headline-lg-mobile": ["Plus Jakarta Sans"], "label-sm": ["Plus Jakarta Sans"],
						"headline-lg": ["Plus Jakarta Sans"]
					},
					"fontSize": {
						"body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
						"headline-xl": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "800" }],
						"label-bold": ["14px", { "lineHeight": "20px", "fontWeight": "700" }],
						"body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
						"headline-lg-mobile": ["28px", { "lineHeight": "36px", "fontWeight": "700" }],
						"label-sm": ["12px", { "lineHeight": "16px", "fontWeight": "500" }],
						"headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }]
					}
				},
			},
		}
	</script>

	<style>
		.material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; display: inline-block; vertical-align: middle; }
		.active-ring { box-shadow: 0 0 0 2px white, 0 0 0 4px #835500; }
		.custom-scrollbar::-webkit-scrollbar { width: 4px; }
		.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
		.custom-scrollbar::-webkit-scrollbar-thumb { background: #d7c3ae; border-radius: 10px; }
		.no-scrollbar::-webkit-scrollbar { display: none; }
		.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
	</style>
	@yield('styles')
</head>
<body class="bg-background text-on-surface font-body-md min-h-screen overflow-x-hidden selection:bg-primary-container selection:text-on-primary-container">

	{{-- ===== Top Navigation Bar ===== --}}
	<header class="bg-surface-bright dark:bg-surface-container-lowest shadow-sm flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-4 sticky top-0 z-50">
		<div class="flex items-center gap-8">
			<a href="{{ route('home') }}" class="flex items-center gap-2">
					@if($konten?->logo)
						<img src="{{ asset('storage/' . $konten->logo) }}" alt="{{ $konten->nama_toko }}" class="h-10 w-auto object-contain" />
					@else
						<span class="text-headline-lg font-headline-lg font-bold text-primary dark:text-primary-fixed-dim tracking-tight">{{ $konten?->nama_toko ?? 'Nacos Meal' }}</span>
					@endif
				</a>
			<nav class="hidden md:flex gap-6">
				<a class="@yield('nav_shop', 'text-on-surface-variant font-medium hover:text-primary') transition-colors font-label-bold text-label-bold" href="{{ route('catalog') }}">Shop</a>
				<a class="text-on-surface-variant font-medium hover:text-primary transition-colors font-label-bold text-label-bold" href="{{ route('catalog') }}">Basreng</a>
				<a class="text-on-surface-variant font-medium hover:text-primary transition-colors font-label-bold text-label-bold" href="{{ route('catalog') }}">Makaroni</a>
				<a class="text-on-surface-variant font-medium hover:text-primary transition-colors font-label-bold text-label-bold" href="{{ route('catalog') }}">Cookies</a>
			</nav>
		</div>
		<div class="flex items-center gap-4">
			<div class="hidden md:flex items-center bg-surface-container rounded-full px-4 py-2">
				<span class="material-symbols-outlined text-on-surface-variant text-sm mr-2">search</span>
				<input class="bg-transparent border-none focus:ring-0 text-sm w-48" placeholder="Cari cemilan..." type="text" />
			</div>
			<a href="{{ route('checkout') }}" class="text-primary hover:bg-surface-container p-2 rounded-full transition-colors relative">
				<span class="material-symbols-outlined">shopping_cart</span>
				@if(($cartCount ?? 0) > 0)<span class="absolute top-0 right-0 bg-secondary text-white text-[10px] min-w-4 h-4 px-1 flex items-center justify-center rounded-full">{{ $cartCount }}</span>@endif
			</a>
			<button class="text-primary hover:bg-surface-container p-2 rounded-full transition-colors">
				<span class="material-symbols-outlined">person</span>
			</button>
		</div>
	</header>

	@if(session('success') || session('error') || $errors->any())
	<div class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop pt-md space-y-2">
		@if(session('success'))<div class="flex items-center gap-2 bg-primary/10 text-primary border border-primary/20 rounded-xl px-4 py-3 font-label-bold"><span class="material-symbols-outlined">check_circle</span>{{ session('success') }}</div>@endif
		@if(session('error'))<div class="flex items-center gap-2 bg-error/10 text-error border border-error/20 rounded-xl px-4 py-3 font-label-bold"><span class="material-symbols-outlined">error</span>{{ session('error') }}</div>@endif
		@if($errors->any())<div class="flex items-center gap-2 bg-error/10 text-error border border-error/20 rounded-xl px-4 py-3 font-label-bold"><span class="material-symbols-outlined">error</span>Periksa kembali isian formulir Anda.</div>@endif
	</div>
	@endif

	@yield('content')

	{{-- ===== Footer ===== --}}
	<footer class="bg-surface-container-highest dark:bg-surface-container-low border-t border-outline-variant w-full px-margin-mobile md:px-margin-desktop py-lg grid grid-cols-1 md:grid-cols-4 gap-gutter">
		<div class="flex flex-col gap-sm">
			@if($konten?->logo)
				<img src="{{ asset('storage/' . $konten->logo) }}" alt="{{ $konten->nama_toko }}" class="h-12 w-auto object-contain" />
			@else
				<div class="text-headline-lg font-headline-lg font-bold text-primary dark:text-primary-fixed-dim">{{ $konten?->nama_toko ?? 'Nacos Meal' }}</div>
			@endif
			<p class="font-body-md text-on-surface-variant">Camilan nikmat dengan bumbu mantap yang bikin kamu nagih terus setiap harinya!</p>
			<div class="flex gap-sm mt-md">
				@if($konten?->instagram)<a class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center hover:text-primary transition-colors" href="{{ $konten->instagram }}" target="_blank" rel="noopener"><span class="material-symbols-outlined">photo_camera</span></a>@endif
				@if($konten?->tiktok)<a class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center hover:text-primary transition-colors" href="{{ $konten->tiktok }}" target="_blank" rel="noopener"><span class="material-symbols-outlined">music_note</span></a>@endif
				@if($konten?->youtube)<a class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center hover:text-primary transition-colors" href="{{ $konten->youtube }}" target="_blank" rel="noopener"><span class="material-symbols-outlined">smart_display</span></a>@endif
				@if($konten?->x)<a class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center hover:text-primary transition-colors" href="{{ $konten->x }}" target="_blank" rel="noopener"><span class="material-symbols-outlined">alternate_email</span></a>@endif
			</div>
		</div>
		<div class="flex flex-col gap-sm">
			<h5 class="font-label-bold text-label-bold text-on-surface">Produk</h5>
			<nav class="flex flex-col gap-xs">
				<a class="text-on-surface-variant font-body-md hover:text-primary transition-colors" href="{{ route('catalog') }}">Basreng</a>
				<a class="text-on-surface-variant font-body-md hover:text-primary transition-colors" href="{{ route('catalog') }}">Makaroni</a>
				<a class="text-on-surface-variant font-body-md hover:text-primary transition-colors" href="{{ route('catalog') }}">Cookies</a>
				<a class="text-on-surface-variant font-body-md hover:text-primary transition-colors" href="{{ route('catalog') }}">Paket Hampers</a>
			</nav>
		</div>
		<div class="flex flex-col gap-sm">
			<h5 class="font-label-bold text-label-bold text-on-surface">Bantuan</h5>
			<nav class="flex flex-col gap-xs">
				<a class="text-on-surface-variant font-body-md hover:text-primary transition-colors" href="#">Privacy Policy</a>
				<a class="text-on-surface-variant font-body-md hover:text-primary transition-colors" href="#">Shipping Info</a>
				<a class="text-on-surface-variant font-body-md hover:text-primary transition-colors" href="#">Contact Us</a>
				<a class="text-on-surface-variant font-body-md hover:text-primary transition-colors" href="#">Instagram</a>
			</nav>
		</div>
		<div class="flex flex-col gap-sm">
			<h5 class="font-label-bold text-label-bold text-on-surface">Hubungi Kami</h5>
			<a class="flex items-start gap-xs text-on-surface-variant hover:text-primary transition-colors" href="{{ $konten?->lokasi ?? '#' }}" target="_blank" rel="noopener">
				<span class="material-symbols-outlined text-[20px]">location_on</span>
				<span class="text-label-sm font-body-md">Lihat Lokasi di Maps</span>
			</a>
			<div class="flex items-center gap-xs text-on-surface-variant">
				<span class="material-symbols-outlined text-[20px]">mail</span>
				<span class="text-label-sm font-body-md">{{ $konten?->email ?? 'halo@nacosmeal.com' }}</span>
			</div>
			<div class="mt-md">
				<div class="w-20 h-20 border border-outline-variant rounded-xl flex items-center justify-center p-2">
					<span class="font-bold text-lg text-on-surface-variant">حلال</span>
				</div>
			</div>
		</div>
		<div class="md:col-span-4 mt-lg pt-md border-t border-outline-variant flex flex-col md:flex-row justify-between items-center gap-md">
			<p class="font-label-sm text-label-sm text-on-surface-variant">© {{ date('Y') }} Nacos Meal - Dijamin Nagih Terus!!</p>
			<div class="flex gap-md">
				<span class="material-symbols-outlined text-on-surface-variant text-4xl">payments</span>
				<span class="material-symbols-outlined text-on-surface-variant text-4xl">account_balance_wallet</span>
			</div>
		</div>
	</footer>

	<script>
		window.addEventListener('scroll', () => {
			const header = document.querySelector('header');
			if (!header) return;
			header.classList.toggle('shadow-md', window.scrollY > 20);
		});
	</script>
	@yield('scripts')
</body>
</html>
