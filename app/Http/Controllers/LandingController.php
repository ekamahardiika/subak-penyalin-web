<?php

namespace App\Http\Controllers;

use App\Models\HargaBroadcast;
use App\Models\Product;
use App\Services\HargaBerasService;
use Illuminate\Support\Carbon;

class LandingController extends Controller
{
    /**
     * Kab/Kota di Bali pada panelharga.badanpangan.go.id.
     * Hanya Denpasar (280) yang terkonfirmasi dari data Anda; sisanya
     * diasumsikan berurutan (Badung 272 ... Tabanan 279), cek lagi lewat DevTools.
     */
        private const DISTRICTS = [
        ['id' => 274, 'name' => 'Kab. Badung'],
        ['id' => 277, 'name' => 'Kab. Bangli'],
        ['id' => 279, 'name' => 'Kab. Buleleng'],
        ['id' => 275, 'name' => 'Kab. Gianyar'],
        ['id' => 272, 'name' => 'Kab. Jembrana'],
        ['id' => 278, 'name' => 'Kab. Karangasem'],
        ['id' => 276, 'name' => 'Kab. Klungkung'],
        ['id' => 273, 'name' => 'Kab. Tabanan'],
        ['id' => 280, 'name' => 'Kota Denpasar'],
    ];

    public function home(HargaBerasService $hargaBeras)
    {
        $products = Product::where('status', 'aktif')
            ->take(6)
            ->get();

        $riwayat = HargaBroadcast::orderByDesc('tanggal')->get();

        $hargaTerbaru = $riwayat->first();

        $riwayatUntukGrafik = $riwayat
            ->take(30)
            ->sortBy('tanggal')
            ->values();

        $chartLabels = $riwayatUntukGrafik
            ->map(fn ($h) => Carbon::parse($h->tanggal)->translatedFormat('d M'))
            ->toArray();

        $chartData = $riwayatUntukGrafik
            ->pluck('harga_gabah')
            ->toArray();

        $districts = self::DISTRICTS;

        $selectedDistrict = request()->integer('district_id') ?: null;

        // abaikan id yang tidak ada di daftar
        if ($selectedDistrict && !collect($districts)->contains('id', $selectedDistrict)) {
            $selectedDistrict = null;
        }

        $hargaApi = $hargaBeras->get($selectedDistrict);

        if (request()->ajax()) {
            return view('landing.partials.harga-acuan', compact(
                'hargaApi',
                'hargaTerbaru'
            ));
        }

        return view('landing.home', compact(
            'products',
            'riwayat',
            'hargaTerbaru',
            'chartLabels',
            'chartData',
            'hargaApi',
            'districts',
            'selectedDistrict'
        ));
    }
}