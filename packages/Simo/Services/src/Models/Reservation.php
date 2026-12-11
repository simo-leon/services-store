<?php

namespace Simo\Services\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'simo_service_reservations';

    protected $fillable = [
        'reference',
        'service_id',
        'service_label',
        'customer_name',
        'phone',
        'city',
        'service_date',
        'time_slot',
        'notes',
        'status',
        'admin_note',
        'review_rating',
        'review_comment',
        'reviewed_at',
    ];

    protected $casts = [
        'service_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public const STATUS_NEW = 'new';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_DONE = 'done';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_NEW,
        self::STATUS_CONFIRMED,
        self::STATUS_DONE,
        self::STATUS_CANCELLED,
    ];

    public const TIME_SLOTS = [
        '09:00-12:00',
        '14:00-17:00',
        '17:00-19:00',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function files()
    {
        return $this->hasMany(ReservationFile::class, 'reservation_id');
    }

    public function statusLabel(?string $locale = null): string
    {
        return __('simo-services::app.admin.reservations.status.'.$this->status, [], $locale ?: app()->getLocale());
    }

    public function timeSlotLabel(?string $locale = null): string
    {
        return $this->time_slot;
    }
}
