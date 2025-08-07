<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Rennokki\QueryCache\Traits\QueryCacheable;
use Str;

/**
 * App\Models\Specialty
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Doctor[] $doctors
 * @property-read int|null $doctors_count
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Specialty newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Specialty newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Specialty query()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Specialty whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Specialty whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Specialty whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Specialty whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Specialty whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Specialty extends Model
{
    // use QueryCacheable;

    protected $hidden=['pivot'];

    public function doctors(){
        return $this->belongsToMany('App\Models\Doctor');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(
            function ($query) {
                $query->slug = Str::Slug($query->name);
            }
        );

        static::updating(
            function ($query) {
                $query->slug = Str::Slug($query->name);
            }
        );
    }
}
