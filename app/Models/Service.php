<?php

namespace App\Models;

use Carbon\CarbonInterval;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    public const PACKAGE_TYPES = [
        'kiloan' => 'Kiloan',
        'satuan' => 'Satuan',
        'express' => 'Express',
    ];

    protected $table = 'service';

    protected $fillable = [
        'kode_servis',
        'nama_servis',
        'harga',
        'jenis_paket',
        'estimasi_menit',
    ];

    protected function casts(): array
    {
        return ['estimasi_menit' => 'integer'];
    }

    public function packageTypeLabel(): string
    {
        return self::PACKAGE_TYPES[$this->jenis_paket] ?? 'Belum diisi';
    }

    public function estimatedTimeLabel(): string
    {
        if ($this->estimasi_menit === null) {
            return 'Belum diisi';
        }

        return CarbonInterval::minutes($this->estimasi_menit)->cascade()->locale('id')->forHumans();
    }
}
