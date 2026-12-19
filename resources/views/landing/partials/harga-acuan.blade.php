@if ($hargaApi && !empty($hargaApi['ada_harga']))

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl mx-auto">

        @foreach ($hargaApi['items'] as $item)
            <div class="rounded-3xl border border-green-200 bg-green-50/50 p-8 text-center shadow-sm">

                <div class="w-12 h-12 mx-auto mb-4 rounded-full bg-green-100 flex items-center justify-center">
                    <i class="fa-solid fa-wheat-awn text-green-700 text-xl"></i>
                </div>

                <p class="text-sm text-gray-600 font-semibold">
                    {{ $item['nama'] }}
                </p>

                @if ($item['harga'] !== null)
                    <p class="text-4xl font-black text-green-700 mt-3">
                        Rp {{ number_format($item['harga'], 0, ',', '.') }}
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        per kg
                    </p>

                    @if ($item['kemarin'])
                        <p class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200 rounded-full px-3 py-1.5 mt-5">
                            <i class="fa-regular fa-clock"></i>
                            Harga per
                            {{ \Illuminate\Support\Carbon::parse($item['tanggal'])->translatedFormat('d F Y') }}
                            · data hari ini belum masuk
                        </p>
                    @elseif ($item['selisih'] > 0)
                        <p class="text-sm font-semibold text-red-600 mt-5">
                            <span class="inline-flex items-center gap-1">
                                <i class="fa-solid fa-arrow-trend-up"></i>
                                Naik
                            </span>
                            Rp {{ number_format($item['selisih'], 0, ',', '.') }}
                            <span>({{ number_format($item['persen'], 2, ',', '.') }}%)</span>
                        </p>
                    @elseif ($item['selisih'] < 0)
                        <p class="text-sm font-semibold text-green-600 mt-5">
                            <span class="inline-flex items-center gap-1">
                                <i class="fa-solid fa-arrow-trend-down"></i>
                                Turun
                            </span>
                            Rp {{ number_format(abs($item['selisih']), 0, ',', '.') }}
                            <span>({{ number_format(abs($item['persen']), 2, ',', '.') }}%)</span>
                        </p>
                    @else
                        <p class="text-sm text-gray-400 mt-5">
                            <span class="inline-flex items-center gap-1">
                                <i class="fa-solid fa-minus"></i>
                                Stabil
                            </span>
                        </p>
                    @endif
                @else
                    <p class="text-lg font-bold text-gray-400 mt-5">
                        Harga belum tersedia
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        Belum ada transaksi tercatat
                    </p>
                @endif
            </div>
        @endforeach

    </div>

    <p class="text-xs text-gray-400 text-center mt-6">
        Sumber: Panel Harga Badan Pangan Nasional (Harga Tingkat Produsen)
        · Data final diperbarui setiap hari sekitar pukul 14.30 WIB
    </p>
@else
    <div class="max-w-md mx-auto rounded-3xl border border-dashed border-gray-300 bg-gray-50 p-10 text-center">

        <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
            <i class="fa-solid fa-box-open text-gray-400 text-2xl"></i>
        </div>

        <p class="text-base font-bold text-gray-700">
            Data harga belum tersedia
        </p>

        <p class="text-sm text-gray-500 mt-2 leading-relaxed">
            Belum ada data harga gabah untuk wilayah ini.
            Silakan pilih wilayah lain atau coba lagi setelah pukul 14.30 WIB.
        </p>

        <p class="text-xs text-gray-400 mt-4">
            Sumber: Panel Harga Badan Pangan Nasional
        </p>

    </div>
@endif