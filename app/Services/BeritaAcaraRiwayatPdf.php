<?php

namespace App\Services;

use App\Models\Riwayat;
use FPDF;

class BeritaAcaraRiwayatPdf
{
    public function generate(Riwayat $riwayat): string
    {
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->SetTitle($this->text('Berita Acara Serah Terima'));
        $pdf->SetMargins(20, 18, 20);
        $pdf->SetAutoPageBreak(true, 18);
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 15);
        $pdf->Cell(0, 8, $this->text('BERITA ACARA SERAH TERIMA'), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 6, $this->text('BUKTI PENYERAHAN DOKUMEN SERTIPIKAT'), 0, 1, 'C');
        $pdf->Ln(8);

        $pdf->SetFont('Arial', '', 11);
        $tanggal = $riwayat->tanggal->locale('id')->translatedFormat('d F Y');
        $pdf->MultiCell(0, 7, $this->text('Pada tanggal '.$tanggal.', telah dilakukan serah terima dokumen sertipikat dengan rincian sebagai berikut:'));
        $pdf->Ln(3);

        $this->row($pdf, 'Nomor Sertipikat', $riwayat->sertipikat->nomor_sertipikat);
        $this->row($pdf, 'Jenis Sertipikat', $riwayat->sertipikat->jenis);
        $this->row($pdf, 'Atas Nama', $riwayat->sertipikat->atas_nama);
        $this->row($pdf, 'Nama yang Menyerahkan', $riwayat->nama_menyerahkan);
        $this->row($pdf, 'Nama yang Menerima', $riwayat->nama_menerima);
        $this->row($pdf, 'Keperluan', $riwayat->keperluan, 18);

        $pdf->Ln(8);
        $pdf->MultiCell(0, 7, $this->text('Demikian berita acara serah terima ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.'));
        $pdf->Ln(14);

        $signatureWidth = 85;
        $pdf->Cell($signatureWidth, 6, $this->text('Yang Menyerahkan,'), 0, 0, 'C');
        $pdf->Cell($signatureWidth, 6, $this->text('Yang Menerima,'), 0, 1, 'C');
        $pdf->Ln(24);
        $pdf->SetFont('Arial', 'BU', 11);
        $pdf->Cell($signatureWidth, 6, $this->text($riwayat->nama_menyerahkan), 0, 0, 'C');
        $pdf->Cell($signatureWidth, 6, $this->text($riwayat->nama_menerima), 0, 1, 'C');

        return $pdf->Output('S');
    }

    private function row(FPDF $pdf, string $label, string $value, int $height = 9): void
    {
        $labelWidth = 55;
        $valueWidth = 115;
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell($labelWidth, $height, $this->text($label), 1, 0, 'L');
        $pdf->SetFont('Arial', '', 10);
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->MultiCell($valueWidth, 6, $this->text($value), 1, 'L');
        $usedHeight = $pdf->GetY() - $y;

        if ($usedHeight < $height) {
            $pdf->SetXY($x, $y);
            $pdf->Cell($valueWidth, $height, '', 1);
            $pdf->SetY($y + $height);
        }
    }

    private function text(string $value): string
    {
        return iconv('UTF-8', 'windows-1252//TRANSLIT', $value) ?: $value;
    }
}
