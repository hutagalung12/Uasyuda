<?php

namespace App\Http\Controllers\Api;

use App\Models\Lapangan;
use App\Http\Controllers\Controller;
use App\Http\Resources\LapanganResource;

class LapanganController extends Controller
{
    public function index()
    {
        return LapanganResource::collection(Lapangan::all());
    }
}