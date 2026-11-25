<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'status'];

    protected function casts(): array
    {
        return [
            'is_archived' => 'boolean',
        ];
    }
}
