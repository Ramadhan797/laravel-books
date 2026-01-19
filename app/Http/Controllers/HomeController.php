<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Buku;
use RealRashid\SweetAlert\Facades\Alert;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->email == 'fika1717@gmail.com') {
            // Statistik untuk admin
            $totalPenjualanHari = \App\Models\Penjualan::whereDate('tanggal_penjualan', today())->sum('harga_total');
            $totalPenjualanBulan = \App\Models\Penjualan::whereMonth('tanggal_penjualan', now()->month)->whereYear('tanggal_penjualan', now()->year)->sum('harga_total');
            $totalPenjualanTahun = \App\Models\Penjualan::whereYear('tanggal_penjualan', now()->year)->sum('harga_total');

            $produkTerlaris = \App\Models\Penjualan::selectRaw('buku_id, SUM(jumlah) as total_jumlah')
                ->groupBy('buku_id')
                ->orderBy('total_jumlah', 'desc')
                ->with('buku')
                ->first();

            return view('home.index', compact('user', 'totalPenjualanHari', 'totalPenjualanBulan', 'totalPenjualanTahun', 'produkTerlaris'));
        } else {
            // Untuk user biasa, tampilkan daftar buku
            $bukus = \App\Models\Buku::with(['kategori', 'penerbit'])->paginate(10);
            return view('home.index', compact('user', 'bukus'));
        }

        // Return view dashboard/home dengan data user
        return view('home.index', compact('user'));
    }

    public function beli(Request $request, Buku $buku)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        if ($buku->stok < $request->jumlah) {
            Alert::error('Stok tidak cukup', 'Stok buku hanya ' . $buku->stok);
            return back();
        }

        // Kurangi stok
        $buku->decrement('stok', $request->jumlah);

        // Buat penjualan
        \App\Models\Penjualan::create([
            'buku_id' => $buku->id,
            'user_id' => Auth::id(),
            'jumlah' => $request->jumlah,
            'harga_total' => $buku->harga * $request->jumlah,
            'tanggal_penjualan' => now(),
        ]);

        Alert::success('Pembelian Berhasil', 'Terima kasih telah membeli buku ' . $buku->judul);
        return back();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
