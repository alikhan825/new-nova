<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;

class Role extends Resource
{
    public static $model = \Spatie\Permission\Models\Role::class;
    public static $title = 'name';
    public static $search = [
        'id', 'name', 'guard_name'
    ];
    public static $group = 'Roles & Permissions';

    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),
            Text::make('Name')->sortable()->rules('required'),
            Text::make('Guard Name', 'guard_name')->sortable()->rules('required'),
            Text::make('Permissions', function () {
                return $this->permissions->pluck('name')->implode(', ');
            })->onlyOnIndex(),
            DateTime::make('Created At', 'created_at')->exceptOnForms(),
            DateTime::make('Updated At', 'updated_at')->exceptOnForms(),
            BelongsToMany::make('Permissions', 'permissions', \App\Nova\Permission::class),
        ];
    }

    public static function availableForNavigation(
        \Illuminate\Http\Request $request
    ) {
        return true;
    }

    public function actions(NovaRequest $request): array
    {
        return [
            new \App\Nova\Actions\AssignPermissionsToRole,
        ];
    }
} 