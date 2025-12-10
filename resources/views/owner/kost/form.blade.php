<div class="mb-3">
    <label>Nama Kost</label>
    <input type="text" name="nama_kos" class="form-control"
        value="{{ old('nama_kos', $kost->nama_kos ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Lokasi</label>
    <input type="text" name="lokasi" class="form-control"
        value="{{ old('lokasi', $kost->lokasi ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Alamat Lengkap</label>
    <textarea name="alamat_lengkap" class="form-control" required>{{ old('alamat_lengkap', $kost->alamat_lengkap ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Deskripsi</label>
    <textarea name="deskripsi" class="form-control" required>{{ old('deskripsi', $kost->deskripsi ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Fasilitas</label>
    <textarea name="fasilitas" class="form-control" required>{{ old('fasilitas', $kost->fasilitas ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Harga</label>
    <input type="number" name="harga" class="form-control"
        value="{{ old('harga', $kost->harga ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Tipe Kost</label>
    <select name="tipe_kos" class="form-control">
        <option value="putra"  {{ old('tipe_kos', $kost->tipe_kos ?? '') === 'putra' ? 'selected' : '' }}>Putra</option>
        <option value="putri"  {{ old('tipe_kos', $kost->tipe_kos ?? '') === 'putri' ? 'selected' : '' }}>Putri</option>
        <option value="campur" {{ old('tipe_kos', $kost->tipe_kos ?? '') === 'campur' ? 'selected' : '' }}>Campur</option>
    </select>
</div>

<div class="mb-3">
    <label>Sisa Kamar</label>
    <input type="number" name="sisa_kamar" class="form-control"
        value="{{ old('sisa_kamar', $kost->sisa_kamar ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Foto Utama</label>
    <input type="file" name="foto_utama" class="form-control">

    @if(isset($kost) && $kost->foto_utama)
        <img src="{{ asset('storage/' . $kost->foto_utama) }}" width="120" class="mt-2">
    @endif
</div>
