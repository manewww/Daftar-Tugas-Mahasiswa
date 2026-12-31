@extends('layout')
@section('isi')
<main class="lebar"><div class="panel isian">
<h1>{{ $t->exists ? 'Ubah tugas' : 'Tambah tugas' }}</h1>
<form method="POST" class="kolom" action="{{ $t->exists ? route('tugas.update', $t) : route('tugas.store') }}">
  @csrf @if($t->exists) @method('PUT') @endif
  <label class="penuh">Judul tugas <input name="judul" value="{{ old('judul', $t->judul) }}" required></label>
  <label>Mata kuliah <input name="mata_kuliah" value="{{ old('mata_kuliah', $t->mata_kuliah) }}" required></label>
  <label>Dosen (boleh kosong) <input name="dosen" value="{{ old('dosen', $t->dosen) }}"></label>
  <label>Tenggat <input type="datetime-local" name="tenggat" value="{{ old('tenggat', $t->tenggat?->format('Y-m-d\TH:i') ?? now('Asia/Jakarta')->addDay()->format('Y-m-d').'T23:59') }}" required></label>
  <label>Prioritas <select name="prioritas">
    @foreach(['rendah','sedang','tinggi'] as $p)<option value="{{ $p }}" @selected(old('prioritas', $t->prioritas) === $p)>{{ ucfirst($p) }}</option>@endforeach
  </select></label>
  <label class="penuh">Catatan <textarea name="catatan" rows="4">{{ old('catatan', $t->catatan) }}</textarea></label>
  <button class="utama">Simpan tugas</button>
  <a class="tombol" href="{{ route('tugas.index') }}">Batal</a>
</form>
</div></main>
@endsection
