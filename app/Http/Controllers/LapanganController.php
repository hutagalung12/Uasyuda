<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Http\Requests\StoreLapanganRequest;
use App\Http\Requests\UpdateLapanganRequest;
use Illuminate\Support\Facades\Storage;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::latest()->get();
        return view('lapangans.index', compact('lapangans'));
    }

    public function create()
    {
        return view('lapangans.create');
    }

    public function store(StoreLapanganRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('foto_lapangan')) {
            $data['foto_lapangan'] = $request->file('foto_lapangan')
                ->store('foto_lapangan', 'public');
        }

        Lapangan::create($data);

        return redirect()->route('lapangans.index')
            ->with('success', 'Data lapangan berhasil ditambahkan.');
    }

    public function show(Lapangan $lapangan)
    {
        return view('lapangans.show', compact('lapangan'));
    }

    public function edit(Lapangan $lapangan)
    {
        return view('lapangans.edit', compact('lapangan'));
    }

    public function update(UpdateLapanganRequest $request, Lapangan $lapangan)
    {
        $data = $request->validated();

        if ($request->hasFile('foto_lapangan')) {
            if ($lapangan->foto_lapangan) {
                Storage::disk('public')->delete($lapangan->foto_lapangan);
            }

            $data['foto_lapangan'] = $request->file('foto_lapangan')
                ->store('foto_lapangan', 'public');
        }

        $lapangan->update($data);

        return redirect()->route('lapangans.index')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy(Lapangan $lapangan)
    {
        if ($lapangan->foto_lapangan) {
            Storage::disk('public')->delete($lapangan->foto_lapangan);
        }

        $lapangan->delete();

        return redirect()->route('lapangans.index')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }
}