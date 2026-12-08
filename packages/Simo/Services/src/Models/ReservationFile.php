<?php

namespace Simo\Services\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ReservationFile extends Model
{
    protected $table = 'simo_reservation_files';

    protected $fillable = [
        'reservation_id',
        'path',
        'original_name',
        'mime_type',
        'size',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }
}
