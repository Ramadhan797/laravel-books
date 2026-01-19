@include('layout.header')

@if(Auth::user()->email == 'fika1717@gmail.com')
<h2 class="text-xl font-bold">Selamat Datang, Admin!</h2>
@else
<h2 class="text-xl font-bold">Selamat Datang, User!</h2>
@endif

<p>Email: {{ Auth::user()->email }}</p>

@if(Auth::user()->email == 'fika1717@gmail.com')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
    <div class="bg-gradient-to-r from-green-400 to-blue-500 p-6 rounded-xl shadow-lg text-white">
        <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-calendar-day mr-2"></i>Penjualan Hari Ini</h3>
        <p class="text-3xl font-bold mt-2">Rp {{ number_format($totalPenjualanHari, 0, ',', '.') }}</p>
    </div>
    <div class="bg-gradient-to-r from-blue-400 to-purple-500 p-6 rounded-xl shadow-lg text-white">
        <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-calendar-alt mr-2"></i>Penjualan Bulan Ini</h3>
        <p class="text-3xl font-bold mt-2">Rp {{ number_format($totalPenjualanBulan, 0, ',', '.') }}</p>
    </div>
    <div class="bg-gradient-to-r from-purple-400 to-pink-500 p-6 rounded-xl shadow-lg text-white">
        <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-calendar mr-2"></i>Penjualan Tahun Ini</h3>
        <p class="text-3xl font-bold mt-2">Rp {{ number_format($totalPenjualanTahun, 0, ',', '.') }}</p>
    </div>
</div>

@if($produkTerlaris)
<div class="mt-6 bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
    <h3 class="text-xl font-semibold text-gray-800 flex items-center"><i class="fas fa-star text-yellow-500 mr-2"></i>Produk Terlaris</h3>
    <p class="text-lg text-gray-600 mt-2">{{ $produkTerlaris->buku->judul }} - Terjual: <span class="font-bold text-green-600">{{ $produkTerlaris->total_jumlah }}</span> unit</p>
</div>
@endif
@else
<div class="mt-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800 flex items-center"><i class="fas fa-book-open text-blue-500 mr-2"></i>Daftar Buku Tersedia</h3>
        <input type="text" placeholder="Cari buku..." class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($bukus as $buku)
        <div class="bg-white p-4 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-200">
            @if($buku->cover)
                <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover" class="w-full h-48 object-cover mb-4 rounded-lg">
            @else
                <div class="w-full h-48 bg-gray-200 mb-4 rounded-lg flex items-center justify-center">
                    <i class="fas fa-book text-gray-400 text-4xl"></i>
                </div>
            @endif
            <h4 class="text-lg font-semibold text-gray-800 mb-1">{{ $buku->judul }}</h4>
            <p class="text-gray-600 text-sm mb-1"><i class="fas fa-user mr-1"></i>{{ $buku->pengarang }}</p>
            <p class="text-gray-600 text-sm mb-2"><i class="fas fa-tag mr-1"></i>{{ $buku->kategori->nama_kategori }}</p>
            <p class="text-green-600 font-bold text-lg mb-2">Rp {{ number_format($buku->harga, 0, ',', '.') }}</p>
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500"><i class="fas fa-boxes mr-1"></i>Stok: {{ $buku->stok }}</span>
                @if($buku->stok > 0)
                <form action="{{ route('beli', $buku) }}" method="POST" class="flex items-center space-x-2">
                    @csrf
                    <input type="number" name="jumlah" value="1" min="1" max="{{ $buku->stok }}" class="w-16 px-2 py-1 border border-gray-300 rounded text-center text-sm">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-sm transition-colors duration-200"><i class="fas fa-shopping-cart mr-1"></i>Beli</button>
                </form>
                @else
                <span class="text-red-500 text-sm font-medium"><i class="fas fa-times-circle mr-1"></i>Habis</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-6">
        {{ $bukus->links() }}
    </div>
</div>
@endif

@if(Auth::user()->email == 'fika1717@gmail.com')
<h3>Menu Navigasi:</h3>
<ul>
    <li><a href="{{ route('buku.index') }}">Kelola Buku</a></li>
    <li><a href="{{ route('kategori.index') }}">Kelola Kategori</a></li>
    <li><a href="{{ route('penerbit.index') }}">Kelola Penerbit</a></li>
</ul>
@endif
<ul>
    <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
</ul>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
@include('layout.footer')
