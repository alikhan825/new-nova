<?php

namespace App\Nova;

use App\Models\Review as ReviewModel;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\MorphTo;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;

class Review extends Resource
{
    public static $model = ReviewModel::class;
    public static $title = 'id';
    public static $search = [
        'id', 'review', 'status'
    ];

    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Reviewed By', 'user', User::class),
            MorphTo::make('Reviewed', 'reviewable')->types([
                Listing::class,
                Doctor::class,
                // Add other reviewable Nova resources here if needed
            ])->searchable(),
            Text::make('Review', 'review')->onlyOnIndex(),
            Textarea::make('Review', 'review')->onlyOnForms(),
            Select::make('Status')->options([
                'published' => 'Published',
                'pending' => 'Pending',
                'rejected' => 'Rejected',
            ])->displayUsingLabels()->rules('required'),
        ];
    }
} 