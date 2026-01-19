@include('layout.header')
    <h3 class="custom_h3">Edit Buku</h3>
    <form action="{{ route('buku.update', $buku->id) }}" method="post" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="custom_div">
        <label for="" class="custom_label">Judul Buku:</label>
        <input type="text" name="judul" id="" class="custom_input" value="{{ $buku->judul }}">
      </div>
      <div class="custom_div">
        <label for="" class="custom_label">Pengarang:</label>
        <input type="text" name="pengarang" id="" class="custom_input" value="{{ $buku->pengarang }}">
      </div>
      <div class="custom_div">
        <label for="" class="custom_label">Tahun Terbit:</label>
        <input type="text" name="tahun_terbit" id="" class="custom_input" value="{{ $buku->tahun_terbit }}">
      </div>
      <div class="custom_div">
        <label for="" class="custom_label">Stok:</label>
        <input type="number" name="stok" id="" class="custom_input" value="{{ $buku->stok }}" min="0">
      </div>
      <div class="custom_div">
        <label for="" class="custom_label">Harga:</label>
        <input type="number" name="harga" id="" class="custom_input" value="{{ $buku->harga }}" step="0.01" min="0">
      </div>
      <div class="custom_div">
        <label for="" class="custom_label">Penerbit:</label>
        <select name="penerbit_id" id="" class="custom_input">
          @foreach ($penerbit as $p)
          <option value="{{ $p->id }}" {{ ($p->id == $buku->penerbit_id) ? 'selected':''}}>{{ $p->nama_penerbit }}</option>
          @endforeach
        </select>
      </div>
      <div class="custom_div">
        <label for="" class="custom_label">Kategori:</label>
        <select name="kategori_id" id="" class="custom_input">
          @foreach ($kategori as $k)
          <option value="{{ $k->id }}" {{ ($k->id == $buku->kategori_id) ? 'selected':''}}>{{ $k->nama_kategori }}</option>
          @endforeach
        </select>
      </div>
       <div class="custom_div">
        <label for="" class="custom_label">Gambar Sampul:</label>
        @if ($buku->cover)
            <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover Lama" width="90" class="mb-4">
        @endif
        <input type="file" name="file_cover" id="" class="custom_input">
      </div>
        <input type="hidden" name="cover_lama" value="{{ $buku->cover }}">
      <button type="submit" class="custom_tbl_tbh">Ubah</button>
    </form>
@include('layout.footer')
