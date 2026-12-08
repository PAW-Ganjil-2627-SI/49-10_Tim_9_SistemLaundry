<?php

namespace App\Http\Requests;

use App\Models\Mesin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveMesinRequest extends FormRequest
{
    public function rules(): array
    {
        $apiRequest = $this->is('api/*');
        $presence = $apiRequest && $this->isMethod('patch')
            ? ['sometimes', 'required']
            : ['required'];
        $inventoryPresence = $apiRequest ? ['sometimes', 'required'] : ['required'];

        return [
            'kode_mesin' => [...$presence, 'string', 'max:50'],
            'merek' => [...$presence, 'string', 'max:100'],
            'model' => [...$presence, 'string', 'max:100'],
            'jenis_mesin' => [...$inventoryPresence, 'string', Rule::in(array_keys(Mesin::MACHINE_TYPES))],
            'kapasitas_kg' => [...$inventoryPresence, 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999.99'],
            'status_operasional' => [...$inventoryPresence, 'string', Rule::in(array_keys(Mesin::OPERATIONAL_STATUSES))],
        ];
    }
}
