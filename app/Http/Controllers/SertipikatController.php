<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveSertipikatRequest;
use App\Models\LokasiPihak;
use App\Models\Sertipikat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SertipikatController extends Controller
{
    public function index(): View
    {
        return view('sertipikats.index', [
            'sertipikats' => Sertipikat::query()->with('lokasiPihak')->latest()->get(),
            'lokasiPihaks' => LokasiPihak::query()->orderBy('nama')->get(),
        ]);
    }

    public function store(SaveSertipikatRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['scan_sertipikat']);

        if ($request->hasFile('scan_sertipikat')) {
            $data['scan_path'] = $request->file('scan_sertipikat')->store('sertipikat', 'local');
        }

        Sertipikat::query()->create($data);

        return redirect()->route('data-sertipikat.index')->with('success', 'Data sertipikat berhasil ditambahkan.');
    }

    public function update(SaveSertipikatRequest $request, Sertipikat $sertipikat): RedirectResponse
    {
        $data = $request->safe()->except(['scan_sertipikat']);
        $scanLama = $sertipikat->scan_path;

        if ($request->hasFile('scan_sertipikat')) {
            $data['scan_path'] = $request->file('scan_sertipikat')->store('sertipikat', 'local');
        }

        $sertipikat->update($data);

        if (isset($data['scan_path']) && $scanLama) {
            Storage::disk('local')->delete($scanLama);
        }

        return redirect()->route('data-sertipikat.index')->with('success', 'Data sertipikat berhasil diperbarui.');
    }

    public function destroy(Sertipikat $sertipikat): RedirectResponse
    {
        $scanPath = $sertipikat->scan_path;
        $buktiPaths = $sertipikat->riwayats()->whereNotNull('bukti_path')->pluck('bukti_path');
        $sertipikat->delete();

        if ($scanPath) {
            Storage::disk('local')->delete($scanPath);
        }

        Storage::disk('local')->delete($buktiPaths->all());

        return back()->with('success', 'Data sertipikat berhasil dihapus.');
    }

    public function lampiran(Sertipikat $sertipikat): StreamedResponse
    {
        abort_unless($sertipikat->scan_path && Storage::disk('local')->exists($sertipikat->scan_path), 404);

        return Storage::disk('local')->response($sertipikat->scan_path);
    }
}
