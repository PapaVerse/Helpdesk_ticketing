<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    // Add this protected property
    protected $fillable = ['admin_name', 'action', 'target_user'];
}