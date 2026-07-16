<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function reservasiPdf()
    {
        $reservasis = Reservasi::with(['user', 'lapangan'])->latest()->get();

        $pdf = Pdf::loadView('laporan.reservasi-pdf', compact('reservasis'));

        return $pdf->download('laporan-reservasi-futsal.pdf');
    }
}