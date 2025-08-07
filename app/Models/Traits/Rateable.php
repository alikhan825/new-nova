<?php

namespace App\Models\Traits;

use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait Rateable
{
    /**
     * Fetch all ratings for the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function ratings()
    {
        return $this->morphMany(Rating::class, 'rateable');
    }

    /**
     * Scope a query to records rated by the given user.
     *
     * @param  \Illuminate\Database\Eloquent\Builder $query
     * @param  User                                  $user
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRatedBy($query, User $user)
    {
        return $query->whereHas('ratings', function (Builder $query) use ($user) {
            $query->where('user_id', $user->id);
        });
    }

    /**
     * Determine if the model is rated by the given user.
     *
     * @param  User $user
     * @return boolean
     */
    public function isRatedBy()
    {
        if (Auth::check()) {
            return $this->ratings()
                ->where('user_id', auth()->user()->id)
                ->exists();
        }
        return false;

    }

    /**
     * Have the authenticated user rate the model.
     *
     * @param User $user
     * @param int $rating
     * @return boolean
     */
    public function rate(User $user, int $rating)
    {

        if ($this->ratings()
            ->where('user_id', $user->id)
            ->where('rateable_id', $this->id)
            ->exists()) {
            $model = $this->ratings->where('user_id',  $user->id)->where('rateable_id', $this->id)->first();
        } else {
            $model = new Rating();
        }

        $model->user_id = $user->id;
        $model->rating = $rating;
        $this->ratings()->save($model);

        return false;
    }

    /**
     * Gets the average rating for the model
     * @return mixed
     */
    public function averageRating(){
        return $this->ratings()->average('rating');
    }

    /**
     * Returns the ratings count
     *
     * @return integer
     */
    public function ratingsCount()
    {
        return $this->ratings()->count();
    }
} 