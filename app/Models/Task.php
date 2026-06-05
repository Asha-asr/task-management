<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Task extends Model
{
     use HasFactory;
     protected $fillable = [

        'title',

        'description',

        'priority',

        'status',

        'due_date',

        'assigned_to',

        'ai_summary',

        'ai_priority'
    ];

    public function assignedUser()
    {
        return $this->belongsTo(
            User::class,
            'assigned_to'
        );
    }
}
