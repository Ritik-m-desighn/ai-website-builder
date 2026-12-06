<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessFile extends Model
{
    protected $fillable = [
        'business_id',
        'original_name',
        'file_path',
        'mime_type',
        'size_bytes',
        'extracted_text',
        'extraction_status',
        'extraction_error',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}