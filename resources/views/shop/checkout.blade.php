@extends('shop.layouts.app')

@section('title', 'Checkout | ' . ($konten?->nama_toko ?? 'Nacos Meal'))

@section('content')
<main class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop py-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter">
	{{-- Left: Form --}}
	<div class="lg:col-span-7 space-y-md">
		<h1 class="font-headline-lg text-headline-lg text-on-surface mb-base">Checkout Order</h1>

		<form id="checkoutForm" method="POST" action="{{ route('checkout.store') }}" class="space-y-md">
			@csrf
			{{-- Shipping --}}
			<section class="bg-surface-container-lowest p-md rounded-xl shadow-sm border border-outline-variant/30">
				<div class="flex items-center gap-2 mb-md">
					<span class="material-symbols-outlined text-primary">local_shipping</span>
					<h2 class="font-label-bold text-label-bold uppercase tracking-wider">Shipping Address</h2>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-2 gap-md">
					<div class="md:col-span-2">
						<label class="block text-label-sm text-on-surface-variant mb-xs ml-2">Nama Lengkap</label>
						<input name="nama" value="{{ old('nama') }}" class="w-full bg-surface-container-low border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl py-3 px-4 outline-none transition-all" placeholder="Budi Santoso" type="text" />
						@error('nama')<span class="text-error text-label-sm ml-2">{{ $message }}</span>@enderror
					</div>
					<div>
						<label class="block text-label-sm text-on-surface-variant mb-xs ml-2">Nomor Telepon</label>
						<input name="nomor_telepon" value="{{ old('nomor_telepon') }}" class="w-full bg-surface-container-low border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl py-3 px-4 outline-none transition-all" placeholder="+62 812-3456-7890" type="tel" />
						@error('nomor_telepon')<span class="text-error text-label-sm ml-2">{{ $message }}</span>@enderror
					</div>
					<div>
						<label class="block text-label-sm text-on-surface-variant mb-xs ml-2">Kota</label>
						<input name="kota" value="{{ old('kota') }}" class="w-full bg-surface-container-low border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl py-3 px-4 outline-none transition-all" placeholder="Bandung" type="text" />
						@error('kota')<span class="text-error text-label-sm ml-2">{{ $message }}</span>@enderror
					</div>
					<div class="md:col-span-2">
						<label class="block text-label-sm text-on-surface-variant mb-xs ml-2">Alamat Lengkap</label>
						<textarea name="alamat_lengkap" class="w-full bg-surface-container-low border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl py-3 px-4 outline-none transition-all resize-none" placeholder="Jl. Terusan Buah Batu No. 123, Kel. Kujangsari..." rows="3">{{ old('alamat_lengkap') }}</textarea>
						@error('alamat_lengkap')<span class="text-error text-label-sm ml-2">{{ $message }}</span>@enderror
					</div>
				</div>
			</section>

			{{-- Payment --}}
			<section class="bg-surface-container-lowest p-md rounded-xl shadow-sm border border-outline-variant/30">
				<div class="flex items-center gap-2 mb-md">
					<span class="material-symbols-outlined text-primary">account_balance_wallet</span>
					<h2 class="font-label-bold text-label-bold uppercase tracking-wider">Payment Method</h2>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-2 gap-sm">
					<label class="relative flex items-center p-4 rounded-xl border border-outline-variant cursor-pointer hover:bg-surface-container-low transition-all group has-[:checked]:border-primary has-[:checked]:bg-primary/5">
						<input class="hidden peer" name="metode_pembayaran" value="transfer" type="radio" {{ old('metode_pembayaran', 'transfer') === 'transfer' ? 'checked' : '' }} />
						<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center mr-4 group-hover:scale-110 transition-transform"><span class="material-symbols-outlined text-on-surface-variant">account_balance</span></div>
						<div class="flex flex-col"><span class="font-label-bold text-on-surface">Bank Transfer</span><span class="text-label-sm text-on-surface-variant">BCA, Mandiri, BNI</span></div>
						<div class="ml-auto w-5 h-5 rounded-full border-2 border-outline peer-checked:border-primary peer-checked:bg-primary flex items-center justify-center"><div class="w-2 h-2 bg-white rounded-full"></div></div>
					</label>
					<label class="relative flex items-center p-4 rounded-xl border border-outline-variant cursor-pointer hover:bg-surface-container-low transition-all group has-[:checked]:border-primary has-[:checked]:bg-primary/5">
						<input class="hidden peer" name="metode_pembayaran" value="ewallet" type="radio" {{ old('metode_pembayaran') === 'ewallet' ? 'checked' : '' }} />
						<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center mr-4 group-hover:scale-110 transition-transform"><span class="material-symbols-outlined text-on-surface-variant">qr_code_2</span></div>
						<div class="flex flex-col"><span class="font-label-bold text-on-surface">E-Wallet / QRIS</span><span class="text-label-sm text-on-surface-variant">GoPay, OVO, ShopeePay</span></div>
						<div class="ml-auto w-5 h-5 rounded-full border-2 border-outline peer-checked:border-primary peer-checked:bg-primary flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity"><div class="w-2 h-2 bg-white rounded-full"></div></div>
					</label>
				</div>
			</section>
		</form>
	</div>

	{{-- Right: Summary --}}
	<aside class="lg:col-span-5 space-y-md">
		<div class="bg-surface-container-high p-md rounded-2xl sticky top-28 shadow-lg">
			<h2 class="font-headline-lg text-headline-lg-mobile mb-md text-on-surface">Order Summary</h2>

			@if ($items->isEmpty())
				<div class="text-center py-lg text-on-surface-variant">
					<span class="material-symbols-outlined text-6xl mb-2">shopping_cart_off</span>
					<p class="font-body-md mb-md">Keranjang masih kosong.</p>
					<a href="{{ route('catalog') }}" class="inline-block bg-primary text-on-primary px-lg py-3 rounded-xl font-label-bold text-label-bold">Mulai Belanja</a>
				</div>
			@else
				<div class="space-y-sm mb-lg max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
					@foreach ($items as $item)
						<div class="flex gap-4 items-center">
							<div class="w-16 h-16 rounded-xl overflow-hidden bg-surface-container-lowest flex-shrink-0">
								@if ($item->produk->gambar_url)
									<img class="w-full h-full object-cover" alt="{{ $item->produk->nama_produk }}" src="{{ $item->produk->gambar_url }}" />
								@else
									<div class="w-full h-full flex items-center justify-center text-outline"><span class="material-symbols-outlined">image</span></div>
								@endif
							</div>
							<div class="flex-grow">
								<h3 class="font-label-bold text-on-surface">{{ $item->produk->nama_produk }}</h3>
								<p class="text-label-sm text-on-surface-variant">Varian: {{ $item->produk->varian?->nama_varian ?? '-' }}</p>
							</div>
							<div class="text-right">
								<p class="font-label-bold text-on-surface">{{ $item->produk->harga_rupiah }}</p>
								<div class="flex items-center gap-2 justify-end">
									<p class="text-label-sm text-on-surface-variant">x{{ $item->jumlah }}</p>
									<form method="POST" action="{{ route('keranjang.remove', $item->produk) }}">
										@csrf @method('DELETE')
										<button type="submit" class="text-on-surface-variant hover:text-error transition-colors" title="Hapus"><span class="material-symbols-outlined text-[18px]">delete</span></button>
									</form>
								</div>
							</div>
						</div>
					@endforeach
				</div>

				<div class="border-t border-outline-variant/30 pt-md space-y-sm">
					<div class="flex justify-between text-on-surface-variant"><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
					<div class="flex justify-between text-on-surface-variant"><span>Ongkos Kirim</span><span>Rp {{ number_format($ongkir, 0, ',', '.') }}</span></div>
					<div class="flex justify-between items-center pt-base border-t border-dashed border-outline-variant">
						<span class="font-label-bold text-on-surface">Total</span>
						<span class="text-headline-lg font-bold text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
					</div>
				</div>

				<button type="submit" form="checkoutForm" class="w-full mt-lg bg-primary hover:bg-primary/90 text-white font-label-bold text-lg py-4 rounded-xl shadow-lg shadow-primary/20 transform hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-2">
					<span class="material-symbols-outlined">shopping_bag</span> Place Order
				</button>
			@endif

			<div class="mt-md flex justify-center items-center gap-8 border-t border-outline-variant/20 pt-md">
				<div class="flex flex-col items-center">
					<div class="w-12 h-12 rounded-full border-2 border-on-surface/10 flex items-center justify-center mb-1"><span class="font-bold text-xs">حلال</span></div>
					<span class="text-[10px] font-label-bold text-on-surface-variant uppercase tracking-tighter">Halal Certified</span>
				</div>
				<div class="flex flex-col items-center">
					<div class="w-12 h-12 rounded-full border-2 border-on-surface/10 flex items-center justify-center mb-1"><span class="material-symbols-outlined text-primary">verified</span></div>
					<span class="text-[10px] font-label-bold text-on-surface-variant uppercase tracking-tighter">Trusted Seller</span>
				</div>
				<div class="flex flex-col items-center">
					<div class="w-12 h-12 rounded-full border-2 border-on-surface/10 flex items-center justify-center mb-1"><span class="material-symbols-outlined text-secondary">eco</span></div>
					<span class="text-[10px] font-label-bold text-on-surface-variant uppercase tracking-tighter">No Preservatives</span>
				</div>
			</div>
		</div>
	</aside>
</main>
@endsection
