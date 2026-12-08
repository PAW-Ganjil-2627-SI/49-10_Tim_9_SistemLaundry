<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveServiceRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'kode_servis' => ['required', 'string', 'max:30'],
            'nama_servis' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'jenis_paket' => ['required', 'string', Rule::in(array_keys(Service::PACKAGE_TYPES))],
            'estimasi_menit' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ];
    }
}
