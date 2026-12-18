<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trip extends Model
{
    use SoftDeletes;

    public const CATEGORIES = ['safaris' => 'Safaris', 'trekking' => 'Trekking', 'beach' => 'Beach'];

    protected $fillable = ['title', 'slug', 'category', 'description', 'duration_nights', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'duration_nights' => 'integer'];
    }
}
