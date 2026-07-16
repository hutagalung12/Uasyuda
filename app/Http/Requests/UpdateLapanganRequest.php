<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLapanganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_lapangan' => 'required|min:3|max:100',
            'harga_per_jam' => 'required|numeric|min:1000',
            'foto_lapangan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}