<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentItem extends Model
{
    protected $fillable = ['type', 'slug', 'data', 'sort'];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'sort' => 'integer',
        ];
    }
}
