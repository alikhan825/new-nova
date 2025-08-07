<?php

namespace App\Nova;

use App\Models\Client as ClientModel;
use App\Nova\Actions\ShareClientWithListing;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\BelongsToMany;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Laravel\Nova\Fields\Select;

class Client extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Client>
     */
    public static $model = ClientModel::class;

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
        'id',
        'name',
        'email'
    ];

    public static function indexQuery(NovaRequest $request, Builder $query): Builder
    {
        $user = $request->user();
        if (
            (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) ||
            $user->can('manage clients')
        ) {
            return $query->with('cases');
        }
        return $query->where('user_id', $user->id)->with('cases');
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
            BelongsTo::make('Managed By', 'user', User::class),
            BelongsToMany::make('Cases', 'cases', \App\Nova\CaseModel::class)->searchable(),
            Text::make('Name')->rules('required')->required(),
            DateTime::make('Date Of Birth','dob')->rules('required')->required(),
            Text::make('Email')->rules('required')->required(),
            Text::make('Phone Number', 'phone')->rules('required')->required(),
            Text::make('Cases', function () {
                return $this->cases->pluck('friendly_name')->implode(', ');
            })->onlyOnIndex(),
        ];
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
        return [
            new \App\Nova\Actions\AssignCasesToClient,
            (new ShareClientWithListing())->onlyOnTableRow(),
        ];
    }
}
