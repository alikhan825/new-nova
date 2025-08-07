<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use Illuminate\Contracts\Database\Eloquent\Builder;

class CaseModel extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\CaseModel>
     */
    public static $model = \App\Models\CaseModel::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'friendly_name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'friendly_name',
        'external_case_id',
        'id',
    ];

    public static function label()
    {
        return 'Cases';
    }

    public static function indexQuery(NovaRequest $request, Builder $query): Builder
    {
        $user = $request->user();
        if (
            (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) ||
            $user->can('manage cases') ||
            $user->can('view referrals')
        ) {
            return $query;
        }
        return $query->where('user_id', $user->id);
    }

    public static function newQuery()
    {
        return parent::newQuery()->with('clients');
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
            BelongsToMany::make('Clients', 'clients', Client::class)->searchable(),
            Text::make('External Case ID', 'external_case_id')->sortable(),
            Text::make('Friendly Name', 'friendly_name')->required()->sortable()->rules('required'),
            Trix::make('Description')->alwaysShow(),
            Select::make('Status')->options([
                'open' => 'Open',
                'settled' => 'Settled',
                'closed' => 'Closed',
            ])->required()->rules('required'),
            DateTime::make('Accident Date', 'accident_date')->sortable()->rules('required'),
            Text::make('Clients', function () {
                return $this->clients->pluck('name')->implode(', ');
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
            new \App\Nova\Actions\AssignClientsToCase,
        ];
    }
} 