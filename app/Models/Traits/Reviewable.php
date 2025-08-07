<?php

namespace App\Models\Traits;

use App\Models\Review;
use App\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait Reviewable
{
    /**
     * Fetch all reviews for the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    /**
     * Scope a query to records reviewed by the given user.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeReviewedBy($query, int $userId)
    {
        return $query->whereHas('reviews', function (Builder $query) use ($userId) {
            $query->where('user_id', $userId);
        });
    }

    /**
     * Determine if the model is reviewed by the given user.
     *
     * @param  User $user
     * @return boolean
     */
    public function isReviewedBy()
    {
        if (Auth::check()) {
            return $this->reviews()
                ->where('user_id', auth()->user()->id)
                ->exists();
        }
        return false;

    }

    /**
     * Gets the model's review by the given user
     *
     * @param  User $user
     * @return \Illuminate\Database\Eloquent\Model|\Illuminate\Database\Eloquent\Relations\MorphMany|object
     */
    public function reviewBy($userId)
    {
            return $this->reviews()
                ->where('user_id', $userId);

    }

    /**
     * Have the authenticated user review the model.
     *
     * @param $user
     * @param string $review
     * @return boolean
     */
    public function review($user, string $review)
    {

        if ($this->reviews()
            ->where('user_id', $user->id)
            ->where('reviewable_id', $this->id)
            ->exists()) {
            $model = $this->reviews()->where('user_id',  $user->id)->where('reviewable_id', $this->id)->first();
        } else {
            $model = new Review();
        }

        $model->user_id = $user->id;
        $model->review = $review;
        $this->reviews()->save($model);

        return false;
    }

    /**
     * Returns the review count
     *
     * @return integer
     */
    public function reviewsCount()
    {
        return $this->reviews()->count();
    }
} 