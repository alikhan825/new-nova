<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Rating
 *
 * @property int $id
 * @property int $user_id
 * @property int $rateable_id
 * @property int $ratable_type
 * @property int $rating
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Rating newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Rating newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Rating query()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Rating whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Rating whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Rating whereRatableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Rating whereRateableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Rating whereRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Rating whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Rating whereUserId($value)
 * @mixin \Eloquent
 */
class Rating extends Model
{
    /**
     * Fillable fields for a rating.
     *
     * @var array
     */
    protected $fillable = ['user_id', 'rating'];
} 