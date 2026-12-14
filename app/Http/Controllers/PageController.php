<?php

namespace App\Http\Controllers;

use App\Models\Testimoni;
use Illuminate\Http\Request;

class PageController extends Controller
{
    private function getAndIncrementCounter()
    {
        $defaultPath = storage_path('app/counter.txt');
        $path = is_writable(dirname($defaultPath))
            ? $defaultPath
            : sys_get_temp_dir() . '/counter.txt';

        if (!file_exists($path)) {
            $initialCount = ($path !== $defaultPath && file_exists($defaultPath))
                ? (int) trim((string) @file_get_contents($defaultPath))
                : 0;
            @file_put_contents($path, $initialCount);
        }

        $count = (int) trim((string) @file_get_contents($path));
        $count++;
        @file_put_contents($path, $count);

        return $count;
    }

    public function index()
    {
        $pageTitle = 'Beranda - NextGen Course';
        $visitorCount = $this->getAndIncrementCounter();
        return view('index', compact('pageTitle', 'visitorCount'));
    }

    public function galeri()
    {
        $pageTitle = 'Galeri - NextGen Course';
        $visitorCount = $this->getAndIncrementCounter();
        return view('galeri', compact('pageTitle', 'visitorCount'));
    }

    public function kursus()
    {
        $pageTitle = 'Pilihan Kursus - NextGen Course';
        $visitorCount = $this->getAndIncrementCounter();
        return view('kursus', compact('pageTitle', 'visitorCount'));
    }

    public function testimoni(Request $request)
    {
        $pageTitle = 'Testimoni Pelanggan - NextGen Course';
        $visitorCount = $this->getAndIncrementCounter();
        $data = Testimoni::orderBy('id', 'desc')->get();
        $total_komentar = $data->count();
        $edit = $request->has('edit') ? Testimoni::find($request->edit) : null;

        return view('testimoni', compact('pageTitle', 'visitorCount', 'data', 'total_komentar', 'edit'));
    }

    public function simpanTestimoni(Request $request)
    {
        Testimoni::create([
            'nama' => $request->nama,
            'isi' => $request->isi,
            'rating' => $request->rating,
        ]);

        return redirect()->route('testimoni');
    }

    public function ubahTestimoni(Request $request, $id)
    {
        $testimoni = Testimoni::findOrFail($id);
        $testimoni->update([
            'nama' => $request->nama,
            'isi' => $request->isi,
            'rating' => $request->rating,
        ]);

        return redirect()->route('testimoni')->with('success', 'Data sudah diubah');
    }

    public function hapusTestimoni($id)
    {
        Testimoni::destroy($id);
        return redirect()->route('testimoni');
    }
}