<?php

namespace App\Models;

use App\Models\Traits\Reviewable;
use App\Models\Traits\Rateable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use Reviewable, Rateable;

    protected $hidden = ['pivot'];
    protected $fillable = ['web_url', 'created_by'];

    public function __construct(array $attributes = [])
    {
        if (!isset($attributes['created_by']) && auth()->check()) {
            $attributes['created_by'] = auth()->user()->id;
        }

        parent::__construct($attributes);
    }

    public function scopeHasLanguage($query, $language)
    {
        if ($language == null) {
            return $query;
        }
        return $query->whereHas('offered_languages', function (Builder $query) use ($language) {
            $query->where('name', $language);
        });
    }

    public function scopeHasSpecialty($query, $specialty)
    {
        return $query->whereHas('specialties', function (Builder $query) use ($specialty) {
            $query->where('slug', $specialty);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function parent()
    {
        return $this->user();
    }

    public function specialties()
    {
        return $this->belongsToMany(Specialty::class);
    }

    public function listings()
    {
        return $this->belongsToMany(Listing::class);
    }

    /**
     * Should be "languages" but would conflict with Laravel's Request property $languages
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function offered_languages()
    {
        return $this->belongsToMany(Language::class);
    }

    public function lien_types()
    {
        return $this->belongsToMany(LienType::class);
    }
}
