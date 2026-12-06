<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Business extends Model
{
    protected $fillable = [
        'business_name',
        'city',
        'description',
        'website_url',
        'instagram_url',
        'facebook_url',
        'google_business_url',
    ];

    public function files(): HasMany
    {
        return $this->hasMany(BusinessFile::class);
    }

    public function website(): HasOne
    {
        return $this->hasOne(Website::class);
    }
}