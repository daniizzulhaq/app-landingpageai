<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = ['locale', 'name', 'short_description', 'description', 'terms', 'faq'];

    protected function casts(): array
    {
        return ['faq' => 'array'];
    }
}
