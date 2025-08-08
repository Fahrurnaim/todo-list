<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh di‑mass‑assign.
     */
    protected $fillable = [
        'title',
        'description',
        'is_complete',
        'due_at',
        'priority',
    ];

    /**
     * Casting atribut otomatis.
     */
    protected $casts = [
        'is_complete' => 'boolean',
        'due_at'      => 'datetime',
    ];
}
