<?php
namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Review
 *
 * @property int $id
 * @property int $user_id
 * @property int $reviewable_id
 * @property int $reviewable_type
 * @property string $review
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review query()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review whereReview($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review whereReviewableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review whereReviewableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review whereUserId($value)
 * @mixin \Eloquent
 */
class Review extends Model
{

    /**
     * Fillable fields for a review.
     *
     * @var array
     */
    protected $fillable = ['user_id', 'review','status'];

    protected $hidden = ['reviewable_type','reviewable_id'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function reviewable() {
        return $this->morphTo();
    }

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        if (!app()->runningInConsole() && !request()->is('nova*')) {
            static::addGlobalScope('status', function (Builder $builder) {
                $builder->where('status', 'published');
            });
        }
    }
} 