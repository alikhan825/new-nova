<?php

namespace App\Nova\Actions;

use App\Models\Listing;
use App\Notifications\ShareClient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Http\Requests\NovaRequest;

class ShareClientWithListing extends Action
{
    use InteractsWithQueue, Queueable;

    public $name = 'Share Client Information';

    public $confirmButtonText = 'Share';

    /**
     * Perform the action on the given models.
     *
     * @param  \Laravel\Nova\Fields\ActionFields  $fields
     * @param  \Illuminate\Support\Collection  $models
     * @return mixed
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        $listing = Listing::find($fields->share_with);
        foreach ($models as $model) {
            $listing->user->notify(new ShareClient($model));
        }
    }

    /**
     * Get the fields available on the action.
     *
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        $listings = Listing::published()->get();
        $options = $listings->map(function ($listing) {
            return ['value' => $listing->id, 'label' => "{$listing->name} - $listing->city"];
        });
        return [
            Select::make('Share with')->searchable()->options($options->all())->displayUsingLabels()
        ];
    }
} 