<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Lapangan;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StoreReservasiRequest;
use App\Http\Requests\UploadBuktiRequest;

class ReservasiController extends Controller
{
    public function index()
    {
        $role = User::where('id', Auth::id())->value('role');

        if ($role === 'admin_lapangan') {
            $reservasis = Reservasi::with(['user', 'lapangan'])
                ->latest()
                ->get();
        } else {
            $reservasis = Reservasi::with('lapangan')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        }

        return view('reservasis.index', compact('reservasis'));
    }

    public function create()
    {
        $lapangans = Lapangan::all();

        return view('reservasis.create', compact('lapangans'));
    }

    public function store(StoreReservasiRequest $request)
    {
        $lapangan = Lapangan::findOrFail($request->lapangan_id);

        $tanggal = Carbon::parse($request->tanggal);
        $hargaPerJam = $lapangan->harga_per_jam;

        if ($tanggal->isSaturday() || $tanggal->isSunday()) {
            $hargaPerJam = $hargaPerJam + ($hargaPerJam * 50 / 100);
        }

        $total = $hargaPerJam * $request->durasi;

        if ($request->durasi >= 3) {
            $total = $total - ($total * 10 / 100);
        }

        Reservasi::create([
            'user_id' => Auth::id(),
            'lapangan_id' => $request->lapangan_id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'durasi' => $request->durasi,
            'total_bayar' => $total,
            'status' => 'Menunggu Konfirmasi',
        ]);

        return redirect()->route('reservasis.index')
            ->with('success', 'Reservasi berhasil dibuat.');
    }

    public function uploadBuktiForm(Reservasi $reservasi)
    {
        if ($reservasi->user_id != Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        return view('reservasis.upload-bukti', compact('reservasi'));
    }

    public function uploadBukti(UploadBuktiRequest $request, Reservasi $reservasi)
    {
        if ($reservasi->user_id != Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $path = $request->file('bukti_transfer')
            ->store('bukti_transfer', 'public');

        $reservasi->update([
            'bukti_transfer' => $path,
        ]);

        return redirect()->route('reservasis.index')
            ->with('success', 'Bukti transfer berhasil diunggah.');
    }

    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        Gate::authorize('ubah-status-reservasi');

        $request->validate([
            'status' => 'required|in:Dikonfirmasi,Selesai,Dibatalkan',
        ]);

        $reservasi->update([
            'status' => $request->status,
        ]);

        return redirect()->route('reservasis.index')
            ->with('success', 'Status reservasi berhasil diperbarui.');
    }
}