<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class CaseModel extends Model
{
    protected $table = "cases";

    protected $casts = [
        'accident_date' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function clients()
    {
        return $this->belongsToMany(\App\Models\Client::class, 'cases_clients', 'case_id', 'client_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(
            function ($query) {
                $query->user_id = $query->user_id ?? auth()->id();
            }
        );
    }
} 