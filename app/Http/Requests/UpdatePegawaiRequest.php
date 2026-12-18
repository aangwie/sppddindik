<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePegawaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin_lembaga' && !empty($this->user()->kode_lembaga);
    }

    public function rules(): array
    {
        return [
            'nama_pegawai' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'jabatan_id' => 'required|integer|exists:jabatans,id',
            'jabatan_kepegawaian' => 'nullable|string|max:255',
            'pangkat_id' => 'required|integer|exists:pangkats,id',
            'golongan_id' => 'required|integer|exists:golongans,id',
        ];
    }
}
