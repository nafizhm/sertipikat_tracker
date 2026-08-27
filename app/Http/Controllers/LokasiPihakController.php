<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveLokasiPihakRequest;
use App\Models\LokasiPihak;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LokasiPihakController extends Controller
{
    public function index(): View
    {
        return view('lokasi_pihak.index', [
            'lokasiPihaks' => LokasiPihak::query()->orderBy('nama')->get(),
        ]);
    }

    public function store(SaveLokasiPihakRequest $request): RedirectResponse
    {
        LokasiPihak::query()->create($request->validated());

        return redirect()->route('lokasi-pihak.index')->with('success', 'Lokasi / pihak berhasil ditambahkan.');
    }

    public function update(SaveLokasiPihakRequest $request, LokasiPihak $lokasiPihak): RedirectResponse
    {
        $lokasiPihak->update($request->validated());

        return redirect()->route('lokasi-pihak.index')->with('success', 'Lokasi / pihak berhasil diperbarui.');
    }

    public function destroy(LokasiPihak $lokasiPihak): RedirectResponse
    {
        $lokasiPihak->delete();

        return back()->with('success', 'Lokasi / pihak berhasil dihapus.');
    }
}
