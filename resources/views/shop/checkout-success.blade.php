@extends('shop.layouts.app')

@section('title', 'Pesanan Berhasil | ' . ($konten?->nama_toko ?? 'Nacos Meal'))

@section('content')
<main class="max-w-[720px] mx-auto px-margin-mobile md:px-margin-desktop py-xl">
	<div class="bg-surface-container-lowest rounded-3xl shadow-lg border border-outline-variant/30 p-lg text-center">
		<div class="w-20 h-20 mx-auto rounded-full bg-primary/10 flex items-center justify-center mb-md">
			<span class="material-symbols-outlined text-primary" style="font-size:48px; font-variation-settings:'FILL' 1;">check_circle</span>
		</div>
		<h1 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Pesanan Berhasil Dibuat!</h1>
		<p class="text-on-surface-variant font-body-md mb-md">Terima kasih, <span class="font-label-bold text-on-surface">{{ $pesanan->nama }}</span>. Pesanan <span class="font-label-bold text-primary">#{{ $pesanan->id }}</span> sedang kami proses.</p>

		<div class="bg-surface-container-low rounded-2xl p-md text-left space-y-sm mb-md">
			<div class="flex justify-between text-body-md"><span class="text-on-surface-variant">Status</span><span class="font-label-bold capitalize">{{ $pesanan->status }}</span></div>
			<div class="flex justify-between text-body-md"><span class="text-on-surface-variant">Metode Pembayaran</span><span class="font-label-bold">{{ $pesanan->metode_pembayaran === 'transfer' ? 'Bank Transfer' : 'E-Wallet / QRIS' }}</span></div>
			<div class="flex justify-between text-body-md"><span class="text-on-surface-variant">Kirim ke</span><span class="font-label-bold text-right">{{ $pesanan->kota }}</span></div>

			<div class="border-t border-outline-variant/30 pt-sm space-y-2">
				@foreach ($pesanan->items as $item)
					<div class="flex justify-between text-label-sm">
						<span class="text-on-surface">{{ $item->nama_produk }} <span class="text-on-surface-variant">x{{ $item->jumlah }}</span></span>
						<span class="font-label-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
					</div>
				@endforeach
			</div>

			<div class="border-t border-outline-variant/30 pt-sm space-y-1">
				<div class="flex justify-between text-label-sm text-on-surface-variant"><span>Subtotal</span><span>Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</span></div>
				<div class="flex justify-between text-label-sm text-on-surface-variant"><span>Ongkos Kirim</span><span>Rp {{ number_format($pesanan->ongkir, 0, ',', '.') }}</span></div>
				<div class="flex justify-between pt-1"><span class="font-label-bold text-on-surface">Total</span><span class="font-label-bold text-primary text-headline-lg-mobile">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span></div>
			</div>
		</div>

		<div class="flex flex-col sm:flex-row gap-3 justify-center">
			<a href="{{ route('catalog') }}" class="bg-primary text-on-primary px-lg py-3 rounded-xl font-label-bold text-label-bold">Belanja Lagi</a>
			<a href="{{ route('home') }}" class="border border-outline text-on-surface px-lg py-3 rounded-xl font-label-bold text-label-bold hover:bg-surface-container transition-colors">Kembali ke Beranda</a>
		</div>
	</div>
</main>
@endsection
