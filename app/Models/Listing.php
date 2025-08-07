<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Listing extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'address',
        'city',
        'state',
        'zip',
        'phone',
        'd4a_phone',
        'logo_url',
        'location',
        'hours',
        'youtube_url',
        'web_url',
        'linkedin_url',
        'instagram_url',
        'facebook_url',
        'is_featured',
        'status'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($listing) {
            if (empty($listing->slug) && !empty($listing->name)) {
                $listing->slug = Str::slug($listing->name);
            }
        });

        static::updating(function ($listing) {
            if ($listing->isDirty('name') && empty($listing->slug)) {
                $listing->slug = Str::slug($listing->name);
            }
        });
    }

    public function __construct(array $attributes = [])
    {
        if (!isset($attributes['hours']) && auth()->check()) {
            $attributes['hours'] = 'Monday-Friday / 8AM - 5PM';
        }
        parent::__construct($attributes);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class);
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function phoneCalls()
    {
        return $this->morphMany(PhoneCall::class, 'callable');
    }
}
