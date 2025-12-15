@csrf
<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', $mahasiswa->nama ?? '') }}">
    @error('nama')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">NIM</label>
    <input type="text" name="nim" class="form-control" value="{{ old('nim', $mahasiswa->nim ?? '') }}">
    @error('nim')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $mahasiswa->email ?? '') }}">
    @error('email')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Foto (jpg,jpeg,png max 1MB)</label>
    <input type="file" name="foto" class="form-control">
    @if (!empty($mahasiswa->foto))
        <div class="mt-2">Current: <img src="{{ asset('storage/' . $mahasiswa->foto) }}" alt="foto"
                style="height:80px;"></div>
    @endif
    @error('foto')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
