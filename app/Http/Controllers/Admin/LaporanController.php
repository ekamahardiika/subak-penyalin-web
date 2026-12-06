<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->filteredQuery($request);

        $totalPenjualan = (clone $query)->sum('total_harga');

        $orders = $query->latest('tanggal_pesan')->paginate(15)->withQueryString();

        return view('admin.laporan.index', compact('orders', 'totalPenjualan'));
    }

    public function exportPdf(Request $request)
    {
        $query = $this->filteredQuery($request);

        $totalPenjualan = (clone $query)->sum('total_harga');

        $orders = $query->latest('tanggal_pesan')->get();

        $periode = [
            'start' => $request->input('start_date'),
            'end' => $request->input('end_date'),
        ];

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('orders', 'totalPenjualan', 'periode'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-penjualan-'.now()->format('Y-m-d').'.pdf');
    }

    private function filteredQuery(Request $request)
    {
        $query = Order::with('user', 'items.product')->where('status', 'selesai');

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_pesan', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_pesan', '<=', $request->input('end_date'));
        }

        return $query;
    }
}
