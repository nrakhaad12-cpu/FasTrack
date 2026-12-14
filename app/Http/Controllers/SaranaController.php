<?php

namespace App\Http\Controllers;

use App\Models\Sarana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class SaranaController extends Controller
{
    /**
     * Menampilkan halaman publik.
     */
    public function publicIndex()
    {
        $saranas = Sarana::latest()->get();

        return view('public.index', compact('saranas'));
    }

    /**
     * Menampilkan daftar sarana untuk admin.
     */
    public function index()
    {
        $saranas = Sarana::latest()->get();

        return view('sarana.index', compact('saranas'));
    }

    /**
     * Menampilkan formulir tambah sarana.
     */
    public function create()
    {
        return view('sarana.create');
    }

    /**
     * Menyimpan data sarana baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_sarana' => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'lokasi' => 'required|string|max:255',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('sarana', 'public');
        }

        Sarana::create($validated);

        return redirect()->route('sarana.index')
            ->with('success', 'Data sarana berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit.
     */
    public function edit(Sarana $sarana)
    {
        return view('sarana.edit', compact('sarana'));
    }

    /**
     * Memperbarui data sarana.
     */
    public function update(Request $request, Sarana $sarana)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_sarana' => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'lokasi' => 'required|string|max:255',
        ]);

        if ($request->hasFile('gambar')) {

            if ($sarana->gambar) {
                Storage::disk('public')->delete($sarana->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('sarana', 'public');
        }

        $sarana->update($validated);

        return redirect()->route('sarana.index')
            ->with('success', 'Data sarana berhasil diperbarui.');
    }

    /**
     * Menghapus data sarana.
     */
    public function destroy(Sarana $sarana)
    {
        if ($sarana->gambar) {
            Storage::disk('public')->delete($sarana->gambar);
        }

        $sarana->delete();

        return redirect()->route('sarana.index')
            ->with('success', 'Data sarana berhasil dihapus.');
    }

    public function laporanPdf()
{
    $saranas = Sarana::orderBy('nama_sarana', 'asc')->get();

    $pdf = Pdf::loadView('sarana.laporan-pdf', compact('saranas'))
        ->setPaper('a4', 'landscape');

    return $pdf->download('Laporan-Data-Sarana-FasTrack.pdf');
}

public function dashboard()
{
    $totalSarana = Sarana::count();

    $saranaBaik = Sarana::where('kondisi', 'Baik')->count();

    $saranaRusakRingan = Sarana::where('kondisi', 'Rusak Ringan')->count();

    $saranaRusakBerat = Sarana::where('kondisi', 'Rusak Berat')->count();

    return view('admin.dashboard', compact(
        'totalSarana',
        'saranaBaik',
        'saranaRusakRingan',
        'saranaRusakBerat'
    ));
}

public function image($path)
{
    $disk = Storage::disk('public');

    if (!$disk->exists($path)) {
        abort(404);
    }

    return $disk->response($path);
}

}


