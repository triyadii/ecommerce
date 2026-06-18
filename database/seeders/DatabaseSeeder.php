<?php

namespace Database\Seeders;

use App\Models\Jenis;
use App\Models\Konten;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use App\Models\Varian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== User admin =====
        User::updateOrCreate(
            ['email' => 'admin@nacosmeal.com'],
            [
                'name'     => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'status'   => true,
            ],
        );

        // ===== Konten / pengaturan toko =====
        Konten::updateOrCreate(
            ['id' => 1],
            [
                'nama_toko'   => 'Nacos Meal',
                'gambar_hero' => null,
                'judul'       => 'Camilan Nagih Terus!!',
                'sub_judul'   => 'Rasakan sensasi renyah dan bumbu melimpah dari Basreng, Makaroni, dan Cookies premium kami. Dijamin bikin nggak bisa berhenti ngunyah!',
                'instagram'   => 'https://instagram.com/nacosmeal',
                'tiktok'      => 'https://tiktok.com/@nacosmeal',
                'youtube'     => 'https://youtube.com/@nacosmeal',
                'x'           => 'https://x.com/nacosmeal',
                'lokasi'      => 'https://maps.google.com/?q=Jakarta+Timur',
                'email'       => 'halo@nacosmeal.com',
            ],
        );

        // ===== Varian =====
        $original = Varian::firstOrCreate(['nama_varian' => 'Original Daun Jeruk']);
        $balado   = Varian::firstOrCreate(['nama_varian' => 'Balado Daun Jeruk']);

        // ===== Jenis =====
        $basreng  = Jenis::firstOrCreate(['nama_jenis' => 'Basreng']);
        $makaroni = Jenis::firstOrCreate(['nama_jenis' => 'Makaroni']);
        $cookies  = Jenis::firstOrCreate(['nama_jenis' => 'Cookies']);

        // ===== Produk + Penjualan =====
        $produks = [
            ['Basreng 1 Pack',         10000, 'https://lh3.googleusercontent.com/aida-public/AB6AXuBPXrfvAyXgbnwIBO0boKu5-jUmSNnI9G2dbuFtlwt_5vYKmaJ8yBoVI4snnXy-OIHdHAkK4IZ1ZcDzexHwlInFLzxDaFMB3tK2CItI7R3Q4wUf4wWNsD37ZIyOTE873GSq4esl8UuLc_lL1S17H3njvgY0lsFZ5erL-4ik42sAt0n9HAyvIwX4C0tU1fpl_BlnzEM1guMV0lNnPLU5CTi_HgCHNmc7seP95S7HuhQ5R7Ihj0Eqt5Vq2hHoHibjZ1tN-P0Rgy9Q32g', $original, $basreng,  'Varian Original Daun Jeruk - 100gr',              520, 4.9],
            ['Makaroni Toples',        20000, 'https://lh3.googleusercontent.com/aida-public/AB6AXuBKEtKilJRk0tpfnEgamJ-LKvAceJezq4vqOAyiByMxOIDgj__LwRPOMIoqzQYDOl0MhK35SnIu8NUmSNi9-9zV3txtZe3e3YUsOFWdR36_kNqxAq1Tor5F1I968-_zPzhnwrak0dy3DJpSEzM_Ov-C5b5L6AF9rYjYMOTWtj_0TGLY-CYyhNx-jrQk_EMNQfPWKIsK_oX1GmzocyWe4-Sl82thUPRbiVI65HvufTXek_slJQ7Y3B0B8iLqrQffRWlX98P68f0pRI8', $balado,   $makaroni, 'Kemasan Toples Kedap Udara',                      210, 4.7],
            ['Basreng 1/2kg',          40000, 'https://lh3.googleusercontent.com/aida-public/AB6AXuBSd2pyDns4NokzLQTFTbTzKPbClTqMawJvet9J75WJciRBH4DwCIWG-PhTq9Z75R9knG808aWHZu9oNuJVajc2oOYBlTDIwNz-Ru1dn-8ND2BeL6rB1RXCtrFDrwwqPpQlDImze2XfqcRZtYwTArEW8Glg_UFi6p2sVxwWu3p4Es0SUBTUARTmuowOMQ3RaRn_DsYA5ETpiaF5YKC5OvTiRLTRRWNcs6nPR_voWJo4c_1ZXUjo9ufbYDx9w1zYiedkhZuBrae5Mi8', $original, $basreng,  'Porsi Puas - Hemat Banget',                       340, 4.8],
            ['Choco Peanut Cookies',   60000, 'https://lh3.googleusercontent.com/aida-public/AB6AXuBXxRkHXtxee2JtA3ARzt15vt66RvnNfy-3MElcJdlTuM-rxdvJDaJm2tzD3DKc_iQ9xBIvdmoXr0v658SVkxp49cjNFyqClXMpxP0KU3RgsqgvO7EKa85MGGqTQ7g4gb1Xxf79l0bTeakVktBS9atZYV9VPEnxT3dmKLw8xbpyb9kj4FXNGnWF4VXVqTyhNa_l9slrmRAUk8rzrBgeUvcg-oJ4dm9AqoS8cO0ofViAcfWSYhpsRH6Hab3-Irujgv5Hhs3YUy2PjwE', $original, $cookies,  'Toples Sedang 600ml (Pre-Order)',                  95, 4.6],
            ['Basreng 1kg',            75000, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDyRl3bDBlQ6hBXkotYGGFlUaQBa3Y35NUJnUbskR1RDkPLiJuS1Ul1QOg1dWI6gIDbIqyxPVPtdb2SYwTF357MseB4Xz1GXUYWeznCWRTlyfBbbB71BzZG7GROoJHpGEFyCOqJoSqy9UYZRIIbH4KjCrf_Whln-Mct-6GLXULJKxTkwkgjxJGZUxStwL3Z_IvoMPtI0oQkLn6HYAMDL18LX1feq-Iu98wPWGnlYl35P8dBHN8qyTVmhd3uIoA72X3BkDHH8-ZTsGs', $original, $basreng,  'Stok Melimpah untuk Seminggu',                    124, 4.5],
            ['Basreng 1/4kg',          25000, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDtxtmnPLNYGs6wP3zb-GWB9JZGgeCHmDLnADb-CuxBRAPWTNotN7CEKh0xHH3tc6Jqn6WX3T8KXEdzb-TpIeVnyD4HtNFUf_ie1stnGvBrkavBLy_wnjVFED3AosUjL1UCXa-NPqkpv9GA4d68MF2jTR7wdV3xDJYpiiBln7NCLAD5vH7OYXMoQpqRAX-CsPruVB8lbXDX270gDtrzNexyp0tLl0fjs-ZXv0Vjz8WZBU_1v1UERqngylyqC86FHTh9IJR-K6YtK5g', $balado,   $basreng,  'Varian Balado Daun Jeruk',                        180, 4.7],
            ['Cookies Kecil',          30000, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDPS2z5E4DGqvin-pL4zZYVZSh8IRwLH0SmR9FTpQ0s5UfXEnoNwTVleBoUZweRHghXlLYKQ9pf3rNfdlDPGn_xdDb587dSQDqRx3oCqkrsMrdXhnNHJXprgV2aiie1KY91s1tNoRtHQIGI-ZuD69TBKQH9Lt3hwXJkg39DxaCpQ_ow0EOpAviw-2A9X0LOn2BgIZHEbdSIDgEZuzFLkxt2X6iwX4iO8OqFhjuRGZqTIksRifes2PmULGUNX_cFD-_I4yBZCj1LFZg', $original, $cookies,  'Personal Jar (Pre-Order Only)',                    60, 4.8],
            ['Cookies Besar',          90000, 'https://lh3.googleusercontent.com/aida-public/AB6AXuBXxRkHXtxee2JtA3ARzt15vt66RvnNfy-3MElcJdlTuM-rxdvJDaJm2tzD3DKc_iQ9xBIvdmoXr0v658SVkxp49cjNFyqClXMpxP0KU3RgsqgvO7EKa85MGGqTQ7g4gb1Xxf79l0bTeakVktBS9atZYV9VPEnxT3dmKLw8xbpyb9kj4FXNGnWF4VXVqTyhNa_l9slrmRAUk8rzrBgeUvcg-oJ4dm9AqoS8cO0ofViAcfWSYhpsRH6Hab3-Irujgv5Hhs3YUy2PjwE', $original, $cookies,  'Toples Jumbo 1000ml (Pre-Order Only)',             45, 4.9],
        ];

        foreach ($produks as [$nama, $harga, $gambar, $varian, $jenis, $ket, $terjual, $rate]) {
            $produk = Produk::updateOrCreate(
                ['nama_produk' => $nama],
                [
                    'harga'      => $harga,
                    'gambar'     => $gambar,
                    'varian_id'  => $varian->id,
                    'jenis_id'   => $jenis->id,
                    'keterangan' => $ket,
                ],
            );

            Penjualan::updateOrCreate(
                ['produk_id' => $produk->id],
                ['jumlah_terjual' => $terjual, 'rate' => $rate],
            );
        }

        // ===== Pelanggan contoh =====
        Pelanggan::updateOrCreate(
            ['nomor_telepon' => '081234567890'],
            [
                'nama_pelanggan' => 'Budi Santoso',
                'kota'           => 'Bandung',
                'alamat_lengkap' => 'Jl. Terusan Buah Batu No. 123, Kel. Kujangsari, Bandung',
                'password'       => Hash::make('password'),
                'status'         => true,
            ],
        );
    }
}
