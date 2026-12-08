<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mesin extends Model
{
    use HasFactory;

    public const MACHINE_TYPES = [
        'cuci' => 'Mesin cuci',
        'pengering' => 'Pengering',
    ];

    public const OPERATIONAL_STATUSES = [
        'operasional' => 'Operasional',
        'perawatan' => 'Dalam perawatan',
        'tidak_operasional' => 'Tidak operasional',
    ];

    protected $table = 'mesins';

    protected $fillable = [
        'kode_mesin',
        'merek',
        'model',
        'jenis_mesin',
        'kapasitas_kg',
        'status_operasional',
    ];

    protected function casts(): array
    {
        return ['kapasitas_kg' => 'decimal:2'];
    }

    public function machineTypeLabel(): string
    {
        return self::MACHINE_TYPES[$this->jenis_mesin] ?? 'Belum diisi';
    }

    public function capacityLabel(): string
    {
        if ($this->kapasitas_kg === null) {
            return 'Belum diisi';
        }

        $capacity = number_format((float) $this->kapasitas_kg, 2, ',', '.');

        return rtrim(rtrim($capacity, '0'), ',').' kg';
    }

    public function operationalStatusLabel(): string
    {
        return self::OPERATIONAL_STATUSES[$this->status_operasional] ?? 'Belum diisi';
    }
}
