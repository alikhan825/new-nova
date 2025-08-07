<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Rennokki\QueryCache\Traits\QueryCacheable;

/**
 * App\Models\LienType
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LienType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LienType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LienType query()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LienType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LienType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LienType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LienType whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LienType whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class LienType extends Model
{

    protected $hidden=['pivot'];
}
