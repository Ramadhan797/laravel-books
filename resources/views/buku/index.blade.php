@include('layout.header')
    <h3 class="custom_h3">Buku</h3>
    <div style="display: flex; justify-content: space-between; align-items: center;">
    <a href="{{ route('buku.create') }}" class="custom_tbl_tbh">Tambah</a>
    <form action="{{ route('buku.index') }}" method="get" class="custom_form">
        <input type="text" name="q" id="" class="custom_cari" placeholder= "Cari Buku">
        <button type="submit" class="custom_tbl_det ml-2">Cari</button>
    </form>
    </div>
    <table class="min-w-full bg-white rounded-xl shadow-lg overflow-hidden">
    <thead class="bg-gradient-to-r from-blue-500 to-purple-600 text-white">
        <tr>
        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">No</th>
        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Cover</th>
        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Judul Buku</th>
        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Pengarang</th>
        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Tahun</th>
        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Stok</th>
        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Harga</th>
        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Penerbit</th>
        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Kategori</th>
        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($allBuku as $key => $r)
        <tr>
        <td class="custom_td">{{ $key + $allBuku->firstItem() }}</td>
            <td class="custom_td">
                @if ($r->cover)
                    <img src="{{ asset('storage/' . $r->cover) }}" alt="Cover" width="80">
                @endif
            </td>
        <td class="custom_td">{{ $r->judul }}</td>
        <td class="custom_td">{{ $r->pengarang }}</td>
        <td class="custom_td">{{ $r->tahun_terbit }}</td>
        <td class="custom_td">
            @if ($r->stok > 0)
                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $r->stok }}</span>
            @else
                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">Habis</span>
            @endif
        </td>
        <td class="custom_td">Rp {{ number_format($r->harga, 0, ',', '.') }}</td>
        <td class="custom_td">{{ $r->penerbit->nama_penerbit }}</td>
        <td class="custom_td">{{ $r->kategori->nama_kategori }}</td>
        <td class="custom_td">
            <form action="{{ route('buku.destroy', $r->id) }}" method="POST">
            <a href="{{ route('buku.show', $r->id) }}" class="custom_tbl_det">Detail</a>
            <a href="{{ route('buku.edit', $r->id) }}" class="custom_tbl_edt">Edit</a>
            @csrf
            @method('DELETE')
            <button type="submit" class="custom_tbl_hps">Hapus</button>
            </form>
        </td>
        </tr>
        @endforeach
    </tbody>
    </table>
    <div class="mt-3">
        {{ $allBuku->links('vendor.pagination.tailwind') }}
    </div>
@include('layout.footer')
