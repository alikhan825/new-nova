<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $casts = [
        'dob' => 'datetime'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function cases()
    {
        return $this->belongsToMany(\App\Models\CaseModel::class, 'cases_clients', 'client_id', 'case_id');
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
