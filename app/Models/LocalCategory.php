<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocalCategory extends Model
{
    use HasFactory;

    protected $table = 'local_categories';

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'typical_age_range',
        'budget_range_tjs',
        'schedule_notes',
        'khujand_context',
    ];
}
