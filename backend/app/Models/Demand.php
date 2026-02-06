<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demand extends Model
{
     protected $fillable = [
        'client_id',
        'title',
        'priority',
        'sector',
        'responsible',
        'tester',
        'detailed_description',
        'attachments',
        'charged',
        'estimated_time',
        'spent_time',
        'status',
        'returned',
    ];
    protected $casts = [
        'charged' => 'boolean',
        'returned' => 'boolean',
        'estimated_time' => 'integer',
        'spent_time' => 'integer',
    ];
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
