@extends('layout')
@section('isi')
@php
  $beres = $semua->where('selesai', true)->count();
  $belum = $semua->where('selesai', false);
  $telat = $belum->filter(fn ($t) => $t->tenggat->isPast())->count();
  $dekat = $belum->filter(fn ($t) => !$t->tenggat->isPast())->first();
@endphp
<main class="lebar">
  <div class="sapa">
    <div><h1>Halo, {{ auth()->user()->name }}</h1>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</div>
    <a class="tombol utama" href="{{ route('tugas.create') }}">+ Tambah tugas</a>
  </div>
  <div class="angka">
    <div><b>{{ $semua->count() }}</b>Total tugas</div>
    <div><b>{{ $belum->count() }}</b>Belum selesai</div>
    <div><b>{{ $beres }}</b>Sudah selesai</div>
    <div><b style="color:var(--merah)">{{ $telat }}</b>Lewat tenggat</div>
  </div>
  <div class="dua">
    <section class="panel">
      <form class="cari">
        <input name="cari" value="{{ request('cari') }}" placeholder="Cari judul atau mata kuliah">
        <select name="matkul" aria-label="Mata kuliah"><option value="">Semua mata kuliah</option>
          @foreach($semua->pluck('mata_kuliah')->unique()->sort() as $m)<option @selected(request('matkul') === $m)>{{ $m }}</option>@endforeach
        </select>
        <select name="status" aria-label="Status">
          @foreach(['' => 'Semua status', 'belum' => 'Belum selesai', 'selesai' => 'Selesai'] as $v => $l)<option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>@endforeach
        </select>
        <button class="utama">Cari</button>
      </form>
      @forelse($grup as $nama => $isi)
        <h2 class="judulgrup">{{ $nama }}</h2>
        @foreach($isi as $t)
        <article class="baris {{ $t->selesai ? 'usai' : '' }}">
          <form method="POST" action="{{ route('tugas.status', $t) }}">@csrf @method('PATCH')
            <button class="cek" aria-label="Ubah status {{ $t->judul }}">{{ $t->selesai ? '✓' : '' }}</button></form>
          <div class="tgl"><b>{{ $t->tenggat->format('d') }}</b>{{ $t->tenggat->locale('id')->translatedFormat('M') }}</div>
          <div class="isi">
            <strong>{{ $t->judul }}</strong>
            <div>{{ $t->mata_kuliah }}{{ $t->dosen ? ', '.$t->dosen : '' }}</div>
            @if($t->selesai)<span class="label">Selesai</span>
            @else
              <span class="label {{ $nama === 'Lewat tenggat' ? 'telat' : '' }}">{{ $t->sisaWaktu() }}, {{ $t->tenggat->format('H.i') }}</span>
              <span class="label {{ $t->prioritas === 'tinggi' ? 'tinggi' : '' }}">Prioritas {{ $t->prioritas }}</span>
            @endif
            @if($t->catatan)<details><summary>Catatan</summary>{{ $t->catatan }}</details>@endif
          </div>
          <div class="aksi"><a href="{{ route('tugas.edit', $t) }}">Ubah</a>
            <form method="POST" action="{{ route('tugas.destroy', $t) }}" onsubmit="return confirm('Hapus tugas ini?')">@csrf @method('DELETE')<button>Hapus</button></form>
          </div>
        </article>
        @endforeach
      @empty
        <div class="kosong"><h2>Belum ada tugas di sini</h2><p>Tambahkan tugas baru atau ubah pencarianmu.</p><a class="tombol aksen" href="{{ route('tugas.create') }}">Tambah tugas</a></div>
      @endforelse
    </section>
    <aside>
      <div class="panel" style="background:var(--kuning);border-color:var(--kuning)">
        <h3>Tenggat terdekat</h3>
        @if($dekat)<p><strong>{{ $dekat->judul }}</strong><br>{{ $dekat->mata_kuliah }}<br>{{ $dekat->sisaWaktu() }}, {{ $dekat->tenggat->format('H.i') }}</p>
        @else<p>Tidak ada tenggat yang menunggu.</p>@endif
      </div>
      <div class="panel">
        @php $persen = $semua->count() ? round($beres / $semua->count() * 100) : 0; @endphp
        <h3>Progres keseluruhan</h3>
        <p><strong>{{ $persen }}%</strong> ({{ $beres }} dari {{ $semua->count() }} tugas)
        <progress value="{{ $persen }}" max="100"></progress></p>
        <h3>Per mata kuliah</h3>
        @forelse($semua->groupBy('mata_kuliah') as $m => $list)
          <p>{{ $m }} ({{ $list->where('selesai', true)->count() }}/{{ $list->count() }})
          <progress value="{{ $list->where('selesai', true)->count() }}" max="{{ $list->count() }}"></progress></p>
        @empty<p>Muncul setelah kamu menambah tugas.</p>@endforelse
      </div>
    </aside>
  </div>
</main>
@endsection
