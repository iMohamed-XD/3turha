<?php

namespace App\Models;

use App\Http\Controllers\PerfumeController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Buyer extends Model
{
    protected $fillable = [
        'c',
        'perfume_id',
        'fullname',
        'email',
        'phone',
        'message',
        'location',
        'resume',
    ];

    public function perfume(): BelongsTo
    {
        return $this->belongsTo(Perfume::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
