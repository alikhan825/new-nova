<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Panel;
use Laravel\Nova\Resource;
use Illuminate\Contracts\Database\Eloquent\Builder;

class Listing extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Listing>
     */
    public static $model = \App\Models\Listing::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'name',
        'phone',
        'address',
        'city',
        'zip'
    ];

    /**
     * Get the displayable label of the resource.
     *
     * @return string
     */
    public static function label()
    {
        return 'Dashboard';
    }

    /**
     * Get the displayable singular label of the resource.
     *
     * @return string
     */
    public static function singularLabel()
    {
        return 'Dashboard';
    }

    /**
     * Get the group for the resource.
     *
     * @return string
     */
    public static function group()
    {
        return 'Dashboard';
    }

    public static function indexQuery(NovaRequest $request, Builder $query): Builder
    {
        $user = $request->user();
        if (
            (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) ||
            $user->can('edit another users listings') ||
            $user->can('delete another users listings') ||
            $user->can('manage listings without membership') ||
            $user->can('rate listings') ||
            $user->can('manage clinic listings') ||
            $user->can('favorite listings') ||
            $user->can('view listing search') ||
            $user->can('view listing metrics')
        ) {
            return $query->with(['user', 'doctors', 'phoneCalls']);
        }
        return $query->where('user_id', $user->id)->with(['user', 'doctors', 'phoneCalls']);
    }

    /**
     * Get the fields displayed by the resource.
     *
     * @return array<int, \Laravel\Nova\Fields\Field>
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Managed By', 'user', User::class)->hideFromIndex(),
            Image::make('Logo', 'logo_url')->disk('public')->hideFromIndex(),
            Text::make('Name')->sortable(),
            Text::make('Phone')->rules('required'),
            Text::make('D4A Phone', 'd4a_phone')->exceptOnForms(),
            Text::make('Hours of Operation', 'hours')->withMeta([
                'extraAttributes' => [
                    'placeholder' => 'Default is "Monday-Friday / 8AM - 5PM"',
                ],
            ]),
            Text::make('City')->onlyOnIndex(),
            new Panel('Location Information', $this->addressFields()),
            new Panel('Social Information', $this->socialFields()),
            Boolean::make('Is Featured'),
            Text::make('Status'),
            Trix::make('Description'),
            BelongsToMany::make('Doctors', 'doctors', Doctor::class),
            HasMany::make('Photos', 'photos', Photo::class),
        ];
    }

    private function socialFields(): array
    {
        return [
            Text::make('Website Url', 'web_url')->hideFromIndex(),
            Text::make('YouTube Url')->hideFromIndex(),
            Text::make('LinkedIn Url')->hideFromIndex(),
            Text::make('Instagram Url')->hideFromIndex()
        ];
    }

    protected function addressFields(): array
    {
        return [
            Text::make('Address', 'address')->hideFromIndex()->required()->help(
                "Note: Address search autofill may not find all addresses"
            ),
            Text::make('City')->hideFromIndex()->required(),
            Text::make('State')->hideFromIndex()->required(),
            Text::make('Zip Code', 'zip')->hideFromIndex()->required(),
        ];
    }

    public static function relatableDoctors(NovaRequest $request, $query)
    {
        return $query;
    }

    public static function relatableQuery(NovaRequest $request, Builder $query): Builder
    {
        if ($request->user()->can('edit another users listings')) {
            return $query;
        }
        return $query->where('user_id', $request->user()->id);
    }

    /**
     * Get the cards available for the resource.
     *
     * @return array<int, \Laravel\Nova\Card>
     */
    public function cards(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @return array<int, \Laravel\Nova\Filters\Filter>
     */
    public function filters(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @return array<int, \Laravel\Nova\Lenses\Lens>
     */
    public function lenses(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @return array<int, \Laravel\Nova\Actions\Action>
     */
    public function actions(NovaRequest $request): array
    {
        return [];
    }
}
