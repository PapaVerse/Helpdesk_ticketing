<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
protected $fillable = ['user_id', 'subject', 'category', 'description', 'status', 'is_read'];
public static function getStatuses()
    {
        return ['Open', 'In Progress', 'Pending', 'Completed', 'Denied'];
    }

    // In App\Models\Ticket.php
public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}

// In app/Models/Ticket.php
public function messages() {
    return $this->hasMany(Message::class)->orderBy('created_at', 'asc');
}

}