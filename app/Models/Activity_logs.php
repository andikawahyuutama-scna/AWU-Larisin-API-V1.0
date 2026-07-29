<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity_logs extends Model
{
    /** @use HasFactory<\Database\Factories\ActivityLogsFactory> */
     use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'module',
        'activity',
        'description',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(){
        return $this-> belongsTo(User::class);
    }
}
