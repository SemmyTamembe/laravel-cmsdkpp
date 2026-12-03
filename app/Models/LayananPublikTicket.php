<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananPublikTicket extends Model
{
    public const STATUS_RECEIVED = 'diterima';

    public const STATUS_IN_PROGRESS = 'diproses';

    public const STATUS_COMPLETED = 'selesai';

    protected $fillable = [
        'ticket_number',
        'nama',
        'email',
        'telepon',
        'jenis_layanan',
        'uraian',
        'status',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_RECEIVED => 'Diterima',
            self::STATUS_IN_PROGRESS => 'Sedang diproses',
            self::STATUS_COMPLETED => 'Selesai',
            default => 'Status belum diketahui',
        };
    }
}
