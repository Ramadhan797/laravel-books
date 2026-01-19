@include('layout.header')
    <h3 class="custom_h3">Detail Buku</h3>

    @if ($buku->cover)
        <div style="text-align: center;">
            <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover Buku" style="display: block; margin: 0 auto; width: 150px; height: auto;">
        </div>
    @endif
    <table class="custom_table">
      <tbody>
        <tr>
          <td width="150px" class="custom_td1">Judul Buku</td>
          <td width="2px" class="custom_td1">:</td>
          <td class="custom_td1">{{ $buku->judul }}</td>
        </tr>
        <tr>
          <td class="custom_td1">Pengarang</td>
          <td class="custom_td1">:</td>
          <td class="custom_td1">{{ $buku->pengarang }}</td>
        </tr>
        <tr>
          <td class="custom_td1">Tahun Terbit</td>
          <td class="custom_td1">:</td>
          <td class="custom_td1">{{ $buku->tahun_terbit }}</td>
        </tr>
        <tr>
          <td class="custom_td1">Stok</td>
          <td class="custom_td1">:</td>
          <td class="custom_td1">
            @if ($buku->stok > 0)
                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $buku->stok }} tersedia</span>
            @else
                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">Stok habis</span>
            @endif
          </td>
        </tr>
        <tr>
          <td class="custom_td1">Harga</td>
          <td class="custom_td1">:</td>
          <td class="custom_td1">Rp {{ number_format($buku->harga, 0, ',', '.') }}</td>
        </tr>
        <tr>
          <td class="custom_td1">Penerbit</td>
          <td class="custom_td1">:</td>
          <td class="custom_td1">{{ $buku->penerbit->nama_penerbit }}</td>
        </tr>
        <tr>
          <td class="custom_td1">Kategori</td>
          <td class="custom_td1">:</td>
          <td class="custom_td1">{{ $buku->kategori->nama_kategori }}</td>
        </tr>
      </tbody>
    </table>
@include('layout.footer')
