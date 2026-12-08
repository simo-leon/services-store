<?php

namespace Simo\Services\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    public const STATUSES = ['new', 'answered'];

    protected $table = 'simo_inquiries';

    protected $fillable = [
        'name',
        'phone',
        'question',
        'status',
    ];
}
