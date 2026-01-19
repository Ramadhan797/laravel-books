@include('layout.header')
    <h3 class="custom_h3">Buat Buku</h3>
    <form action="{{ route('buku.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <div class="custom_div">
        <label for="" class="custom_label">Judul Buku:</label>
        <input type="text" name="judul" value="{{ old('judul') }}"
        id="" placeholder="Masukkan judul buku" class="custom_input @error('judul')
            custom_validasi
        @enderror">
        @error('judul')
            <div class="mt-1 text-red 500 text-sm">{{ $message }}</div>
        @enderror
      </div>
      <div class="custom_div">
        <label for="" class="cystom_label">Pengarang:</label>
        <input type="text" name="pengarang" value="{{ old('pengarang') }}"
        id="" placeholder="Masukkan pengarang" class="custom_input @error('pengarang')
            custom_validasi
        @enderror">
        @error('pengarang')
            <div class="mt-1 text-red 500 text-sm">{{ $message }}</div>
        @enderror
      </div>
      <div class="custom_div">
        <label for="" class="custom_label">Tahun Terbit:</label>
        <input type="text" name="tahun_terbit" value="{{ old('tahun_terbit') }}"
        id="" placeholder="Masukkan tahun terbit" class="custom_input @error('tahun_terbit')
            custom_validasi
        @enderror">
        @error('tahun_terbit')
            <div class="mt-1 text-red 500 text-sm">{{ $message }}</div>
        @enderror
      </div>
      <div class="custom_div">
        <label for="" class="custom_label">Stok:</label>
        <input type="number" name="stok" value="{{ old('stok', 0) }}"
        id="" placeholder="Masukkan jumlah stok" min="0" class="custom_input @error('stok')
            custom_validasi
        @enderror">
        @error('stok')
            <div class="mt-1 text-red 500 text-sm">{{ $message }}</div>
        @enderror
      </div>
      <div class="custom_div">
        <label for="" class="custom_label">Harga:</label>
        <input type="number" name="harga" value="{{ old('harga', 0) }}" step="0.01"
        id="" placeholder="Masukkan harga buku" min="0" class="custom_input @error('harga')
            custom_validasi
        @enderror">
        @error('harga')
            <div class="mt-1 text-red 500 text-sm">{{ $message }}</div>
        @enderror
      </div>
      <div class="custom_div">
        <label for="" class="custom_label">Penerbit:</label>
        <select name="penerbit_id" value="{{ old('penerbit_id') }}"
        id="" class="custom_input @error('penerbit_id')
            custom_validasi
        @enderror">
            <option value="">Pilih Penerbit</option>
            @foreach ($penerbit as $p)
            <option value="{{ $p->id }}">{{ $p->nama_penerbit }}</option>
        @endforeach
        </select>
        @error('penerbit_id')
            <div class="mt-1 text-red-500 text-sm">{{ $message }}</div>
        @enderror
        </div>
            <div class="custom_div">
        <label for="" class="custom_label">Kategori:</label>
        <select name="kategori_id" id="" class="custom_input @error('kategori_id') custom_validasi @enderror">
            <option value="">Pilih Kategori</option>
            @foreach ($kategori as $k)
            <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                {{ $k->nama_kategori }}
            </option>
            @endforeach
        </select>
        @error('kategori_id')
            <div class="mt-1 text-red-500 text-sm">{{ $message }}</div>
        @enderror
        </div>
        <div class="custom_div">
            <label for="" class="custom_label">Gambar Sampul:</label>
            <input type="file" name="file_cover" id="" class="custom_input">
        </div>
      <button type="submit" class="custom_tbl_tbh">Simpan</button>
    </form>
@include('layout.footer')
