<?php

namespace Simo\Services\Models;

use Illuminate\Database\Eloquent\Model;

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

    /**
     * Admin-only download URL. Design files live on the private disk
     * (see Shop ReservationController); they are never served from a
     * public URL, so only a logged-in admin can open them.
     */
    public function url(): string
    {
        return route('admin.simo.services.reservations.file', ['file' => $this->id]);
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }
}
