<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Buyer;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Perfume extends Model
{
    use HasFactory;
    protected $table = 'perfumes_types';
    protected $fillable = [
                'user_id',
                'name',
                'price',
                'tags',
                'season',
                'discount',
                'ingreadiants',
                'company_name',
                'address',
                'city',
                'state',
                'zipcode',
                'contact_email',
                'contact_phone',
                'company_description',
                'company_logo',
                'perfume_image',
                'description',
            ];
    //Relation to users
    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    //to bookmarks
    public function bookmarks() : BelongsToMany
    {
        return $this->belongsToMany(User::class, 'perfume_user_bookmark')->withTimestamps();
    }

    public function buyers(): HasMany
    {
        return $this->hasMany(Buyer::class);
    }
}
