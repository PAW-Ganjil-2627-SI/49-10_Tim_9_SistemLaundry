<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveCustomerRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama_customer' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'catatan_penanganan' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
