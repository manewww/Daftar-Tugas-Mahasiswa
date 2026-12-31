<?php
namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index(Request $r)
    {
        $semua = Tugas::where('user_id', auth()->id())->orderBy('tenggat')->get();
        $daftar = Tugas::where('user_id', auth()->id())
            ->when($r->cari, fn ($q, $c) => $q->where(fn ($w) => $w->where('judul', 'like', "%$c%")->orWhere('mata_kuliah', 'like', "%$c%")))
            ->when($r->matkul, fn ($q, $m) => $q->where('mata_kuliah', $m))
            ->when($r->status === 'belum', fn ($q) => $q->where('selesai', false))
            ->when($r->status === 'selesai', fn ($q) => $q->where('selesai', true))
            ->orderBy('tenggat')->get();
        $urutan = ['Lewat tenggat', 'Tujuh hari ke depan', 'Masih lama', 'Sudah selesai'];
        $grup = $daftar->groupBy(fn ($t) => $t->kelompok())->sortBy(fn ($v, $k) => array_search($k, $urutan));
        return view('index', compact('semua', 'grup'));
    }

    public function create() { return view('form', ['t' => new Tugas(['prioritas' => 'sedang'])]); }

    public function store(Request $r)
    {
        Tugas::create($this->data($r) + ['user_id' => auth()->id()]);
        return redirect()->route('tugas.index')->with('pesan', 'Tugas disimpan.');
    }

    public function edit(Tugas $tugas) { $this->milikku($tugas); return view('form', ['t' => $tugas]); }

    public function update(Request $r, Tugas $tugas)
    {
        $this->milikku($tugas);
        $tugas->update($this->data($r));
        return redirect()->route('tugas.index')->with('pesan', 'Perubahan disimpan.');
    }

    public function status(Tugas $tugas)
    {
        $this->milikku($tugas);
        $tugas->update(['selesai' => !$tugas->selesai]);
        return back();
    }

    public function destroy(Tugas $tugas)
    {
        $this->milikku($tugas);
        $tugas->delete();
        return back()->with('pesan', 'Tugas dihapus.');
    }

    private function milikku(Tugas $t): void { abort_if($t->user_id != auth()->id(), 403); }

    private function data(Request $r): array
    {
        return $r->validate([
            'judul' => 'required|max:150', 'mata_kuliah' => 'required|max:100', 'dosen' => 'nullable|max:100',
            'tenggat' => 'required|date', 'prioritas' => 'required|in:rendah,sedang,tinggi', 'catatan' => 'nullable|max:2000',
        ]);
    }
}
