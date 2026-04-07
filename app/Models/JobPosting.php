<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPosting extends Model
{
    protected $guarded = []; // Allows mass assignment for quick prototyping

    protected $casts = [
        'reasons' => 'array', // Automatically converts JSON to PHP array
        'is_fake' => 'boolean',
    ];
}
