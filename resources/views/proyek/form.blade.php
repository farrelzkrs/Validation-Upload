@csrf
<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="judul" class="form-control" value="{{ old('judul', $proyek->judul ?? '') }}">
    @error('judul')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $proyek->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Mahasiswa</label>
    <select name="mahasiswa_id" class="form-select">
        <option value="">-- Pilih Mahasiswa --</option>
        @foreach ($mahasiswas as $m)
            <option value="{{ $m->id }}" @selected(old('mahasiswa_id', $proyek->mahasiswa_id ?? '') == $m->id)>{{ $m->nama }}
                ({{ $m->nim }})
            </option>
        @endforeach
    </select>
    @error('mahasiswa_id')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Dosen Pembimbing</label>
    <select name="dosen_id" class="form-select">
        <option value="">-- Pilih Dosen --</option>
        @foreach ($dosens as $d)
            <option value="{{ $d->id }}" @selected(old('dosen_id', $proyek->dosen_id ?? '') == $d->id)>{{ $d->nama }}</option>
        @endforeach
    </select>
    @error('dosen_id')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Dokumen (PDF/DOCX max 2MB)</label>
    <input type="file" name="dokumen" class="form-control">
    @if (!empty($proyek->dokumen))
        <div class="mt-2">Current: <a href="{{ asset('storage/' . $proyek->dokumen) }}" target="_blank">Lihat
                dokumen</a></div>
    @endif
    @error('dokumen')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
        @php $cur = old('status', $proyek->status ?? 'pending'); @endphp
        <option value="pending" @selected($cur == 'pending')>Pending</option>
        <option value="submit" @selected($cur == 'submit')>Submit</option>
        <option value="publish" @selected($cur == 'publish')>Publish</option>
        <option value="ditolak" @selected($cur == 'ditolak')>Ditolak</option>
    </select>
    @error('status')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
