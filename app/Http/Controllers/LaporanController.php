<?php
namespace App\Http\Controllers;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller {
    public function index(Request $r) {
        $cari = $r->string('cari');
        $data = Laporan::where('status', 'disetujui')
            ->where(fn ($q) => $q->where('nama_barang', 'like', "%$cari%")
                ->orWhere('deskripsi', 'like', "%$cari%")->orWhere('lokasi', 'like', "%$cari%"))
            ->when($r->input('jenis'), fn ($q, $j) => $q->where('jenis', $j))
            ->latest()->get();
        $total = Laporan::where('status', 'disetujui')->count();
        $totalHilang = Laporan::where('status', 'disetujui')->where('jenis', 'hilang')->count();
        $totalTemuan = Laporan::where('status', 'disetujui')->where('jenis', 'temuan')->count();
        return view('index', compact('data', 'total', 'totalHilang', 'totalTemuan'));
    }
    public function show(Laporan $laporan) {
        $u = auth()->user();
        abort_unless($laporan->status === 'disetujui' || $u?->role === 'admin' || $u?->id === (int) $laporan->user_id, 404);
        return view('show', compact('laporan'));
    }
    public function store(Request $r) {
        $data = $r->validate([
            'jenis' => 'required|in:hilang,temuan', 'nama_barang' => 'required|max:100',
            'deskripsi' => 'required', 'lokasi' => 'required|max:150',
            'tanggal' => 'required|date|before_or_equal:' . now('Asia/Jakarta')->toDateString(),
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        if ($r->hasFile('foto')) $data['foto'] = $r->file('foto')->store('foto', 'public');
        Laporan::create($data + ['user_id' => $r->user()->id]);
        return redirect('/saya')->with('sukses', 'Laporan terkirim, menunggu verifikasi.');
    }
    public function saya() {
        return view('saya', ['data' => Laporan::where('user_id', auth()->id())->latest()->get()]);
    }
    public function admin() {
        abort_unless(auth()->user()->role === 'admin', 403);
        return view('admin', ['data' => Laporan::whereIn('status', ['menunggu', 'disetujui'])->orderBy('id')->get()]);
    }
    public function status(Request $r, Laporan $laporan) {
        abort_unless($r->user()->role === 'admin', 403);
        $d = $r->validate(['status' => 'required|in:disetujui,ditolak,selesai', 'alasan' => 'required_if:status,ditolak']);
        $asal = $d['status'] === 'selesai' ? 'disetujui' : 'menunggu';
        abort_unless($laporan->status === $asal, 422);
        $laporan->update(['status' => $d['status'], 'alasan_penolakan' => $d['status'] === 'ditolak' ? $d['alasan'] : null]);
        return back()->with('sukses', 'Status diperbarui.');
    }
}
