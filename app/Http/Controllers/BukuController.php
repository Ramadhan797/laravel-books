<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Penerbit;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('q');

        if ($query) {
            $allBuku = Buku::where(function($queryBuilder) use ($query) {
                $queryBuilder->where('judul', 'like', '%' . $query . '%')
                    ->orWhere('pengarang', 'like', '%' . $query . '%')
                    ->orWhere('tahun_terbit', 'like', '%' . $query . '%')
                    ->orWhereHas('penerbit', function($q) use ($query) {
                        $q->where('nama_penerbit', 'like', '%' . $query . '%');
                    })
                    ->orWhereHas('kategori', function($q) use ($query) {
                        $q->where('nama_kategori', 'like', '%' . $query . '%');
                    });
            })->paginate(5);

            $allBuku->appends(['q' => $query]);
        } else {
            $allBuku = Buku::latest()->paginate(5);
        }

        return view('buku.index', compact('allBuku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $penerbit = Penerbit::all();
        $kategori = Kategori::all();
        return view('buku.create', compact('penerbit', 'kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:225',
            'pengarang' => 'required|max:100',
            'tahun_terbit' => 'required|integer|digits:4',
            'kategori_id' => 'required',
            'penerbit_id' => 'required',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'file_cover' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ],[
            'judul.required' => 'Judul harus diisi',
            'pengarang.required' => 'Pengarang harus diisi',
            'tahun_terbit.required' => 'Tahun terbit harus diisi',
            'kategori_id.required' => 'Kategori harus diisi',
            'penerbit_id.required' => 'Penerbit harus diisi',
            'stok.required' => 'Stok harus diisi',
            'stok.integer' => 'Stok harus berupa angka',
            'stok.min' => 'Stok tidak boleh kurang dari 0',
            'harga.required' => 'Harga harus diisi',
            'harga.numeric' => 'Harga harus berupa angka',
            'harga.min' => 'Harga tidak boleh kurang dari 0',
        ]);

        if ($request->hasFile('file_cover')) {
            $file = $request->file('file_cover');
            $originalName = $file->getClientOriginalName();
            $cleanName = $this->cleanFileName($originalName);
            $fileName = $this->generateUniqueFileName($cleanName);
            $validated['cover'] = $file->storeAs('cover', $fileName, 'public');

            \Log::info('File disimpan dengan nama: ' . $fileName);
            \Log::info('Path disimpan: ' . $validated['cover']);
        }

        unset($validated['file_cover']);

        Buku::create($validated);

        Alert::toast('Buku Berhasil Ditambahkan', 'success')->autoClose(3000);

        return redirect()->route('buku.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {
        $penerbit = Penerbit::all();
        $kategori = Kategori::all();
        return view('buku.edit', compact('buku','penerbit', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'judul' => 'required|max:225',
            'pengarang' => 'required|max:100',
            'tahun_terbit' => 'required|integer|digits:4',
            'kategori_id' => 'required',
            'penerbit_id' => 'required',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'file_cover' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        \Log::info('Update Buku - ID: ' . $buku->id);
        \Log::info('Cover saat ini di database: ' . $buku->cover);
        \Log::info('Ada file baru?: ' . ($request->hasFile('file_cover') ? 'YA' : 'TIDAK'));

        if ($request->hasFile('file_cover')) {
            \Log::info('Cover path untuk dihapus: ' . $buku->cover);

            if ($buku->cover) {
                $this->deleteCoverFile($buku->cover);
            }

            $file = $request->file('file_cover');
            $originalName = $file->getClientOriginalName();
            $cleanName = $this->cleanFileName($originalName);
            $fileName = $this->generateUniqueFileName($cleanName);
            $validated['cover'] = $file->storeAs('cover', $fileName, 'public');

            \Log::info('File baru disimpan dengan nama: ' . $fileName);
            \Log::info('Path baru: ' . $validated['cover']);
        }

        unset($validated['file_cover']);
        $buku->update($validated);

        \Log::info('Cover setelah update: ' . $buku->fresh()->cover);

        Alert::toast('Buku Berhasil Diubah', 'Success')->autoClose(3000);

        return redirect()->route('buku.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $buku)
    {
        \Log::info('DELETE Buku - ID: ' . $buku->id);
        \Log::info('Cover yang akan dihapus: ' . $buku->cover);

        if ($buku->cover) {
            $this->deleteCoverFile($buku->cover);
        }

        $buku->delete();
        \Log::info('Record buku berhasil dihapus dari database');

        Alert::toast('Buku Berhasil Dihapus', 'Success')->autoClose(3000);

        return redirect()->route('buku.index');
    }

    private function deleteCoverFile($coverPath)
    {
        if (!$coverPath) {
            \Log::warning('Cover path kosong');
            return false;
        }

        $storagePath = 'public/' . $coverPath;
        if (Storage::exists($storagePath)) {
            Storage::delete($storagePath);
            \Log::info('File berhasil dihapus via Storage: ' . $storagePath);
            return true;
        }

        $fullPath = storage_path('app/public/' . $coverPath);
        if (file_exists($fullPath)) {
            unlink($fullPath);
            \Log::info('File berhasil dihapus via unlink: ' . $fullPath);
            return true;
        }

        \Log::warning('File tidak ditemukan: ' . $coverPath);
        \Log::warning('Storage path: ' . $storagePath);
        \Log::warning('Full path: ' . $fullPath);

        return false;
    }

    /**
     * Helper method untuk membersihkan nama file
     */
    private function cleanFileName($fileName)
    {
        $fileName = preg_replace('/[^A-Za-z0-9\.\_\-]/', '_', $fileName);
        $fileName = preg_replace('/_+/', '_', $fileName);

        return $fileName;
    }

    /**
     * Helper method untuk generate nama file unik
     */
    private function generateUniqueFileName($fileName)
    {
        if (!Storage::exists('public/cover/' . $fileName)) {
            return $fileName;
        }

        $pathInfo = pathinfo($fileName);
        $name = $pathInfo['filename'];
        $extension = isset($pathInfo['extension']) ? '.' . $pathInfo['extension'] : '';

        $counter = 1;
        while (Storage::exists('public/cover/' . $name . '_' . $counter . $extension)) {
            $counter++;
        }

        return $name . '_' . $counter . $extension;
    }
}
