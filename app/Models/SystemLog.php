<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemLog extends Model
{
    protected $fillable = ['action', 'user_id', 'details'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
