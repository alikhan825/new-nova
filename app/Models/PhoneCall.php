<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhoneCall extends Model
{
    protected $fillable = ['call_data'];

    protected $casts = [
        'call_data' => 'array',
    ];

    public function getCalledAttribute()
    {
        return $this->call_data['Called'] ?? '';
    }

    public function getCallerAttribute()
    {
        return $this->call_data['Caller'] ?? '';
    }

    public function getCallerCityAttribute(){
        return $this->call_data['CallerCity'] ?? '';
    }

    public function getCallerStateAttribute(){
        return $this->call_data['CallerState'] ?? '';
    }

    public function getCallerZipAttribute(){
        return $this->call_data['CallerZip'] ?? '';
    }

    public function getCallerNameAttribute(){
        return $this->call_data['CallerName'] ?? '';
    }

    public function callable()
    {
        return $this->morphTo();
    }
} 