<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveRiwayatRequest;
use App\Models\Riwayat;
use App\Models\Sertipikat;
use App\Services\BeritaAcaraRiwayatPdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RiwayatController extends Controller
{
    public function index(): View
    {
        return view('riwayats.index', [
            'riwayats' => Riwayat::query()->with('sertipikat')->latest('tanggal')->latest('id')->get(),
            'sertipikats' => Sertipikat::query()->orderBy('nomor_sertipikat')->get(),
        ]);
    }

    public function store(SaveRiwayatRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['bukti']);

        if ($request->hasFile('bukti')) {
            $data['bukti_path'] = $request->file('bukti')->store('bukti-riwayat', 'local');
        }

        Riwayat::query()->create($data);

        return redirect()->route('riwayat.index')->with('success', 'Riwayat berhasil ditambahkan.');
    }

    public function update(SaveRiwayatRequest $request, Riwayat $riwayat): RedirectResponse
    {
        $data = $request->safe()->except(['bukti']);
        $buktiLama = $riwayat->bukti_path;

        if ($request->hasFile('bukti')) {
            $data['bukti_path'] = $request->file('bukti')->store('bukti-riwayat', 'local');
        }

        $riwayat->update($data);

        if (isset($data['bukti_path']) && $buktiLama) {
            Storage::disk('local')->delete($buktiLama);
        }

        return redirect()->route('riwayat.index')->with('success', 'Riwayat berhasil diperbarui.');
    }

    public function destroy(Riwayat $riwayat): RedirectResponse
    {
        $buktiPath = $riwayat->bukti_path;
        $riwayat->delete();

        if ($buktiPath) {
            Storage::disk('local')->delete($buktiPath);
        }

        return back()->with('success', 'Riwayat berhasil dihapus.');
    }

    public function bukti(Riwayat $riwayat): StreamedResponse
    {
        abort_unless($riwayat->bukti_path && Storage::disk('local')->exists($riwayat->bukti_path), 404);

        return Storage::disk('local')->response($riwayat->bukti_path);
    }

    public function cetak(Riwayat $riwayat, BeritaAcaraRiwayatPdf $pdf): Response
    {
        $riwayat->load('sertipikat');
        $nomorSertipikat = Str::slug($riwayat->sertipikat->nomor_sertipikat) ?: (string) $riwayat->sertipikat->id;
        $filename = 'berita-acara-'.$nomorSertipikat.'.pdf';

        return response($pdf->generate($riwayat), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename='.$filename.'',
        ]);
    }
}
