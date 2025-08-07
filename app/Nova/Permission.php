<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\MultiSelect;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use Laravel\Nova\Fields\BooleanGroup;

class Permission extends Resource
{
    public static $model = \Spatie\Permission\Models\Permission::class;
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
            Text::make('Roles', function () {
                return $this->roles->pluck('name')->implode(', ');
            })->onlyOnIndex(),
            BelongsToMany::make('Roles', 'roles', \App\Nova\Role::class),
            DateTime::make('Created At', 'created_at')->exceptOnForms(),
            DateTime::make('Updated At', 'updated_at')->exceptOnForms(),
        ];
    }

    public static function afterCreate(NovaRequest $request, $model)
    {
        if ($request->has('roles')) {
            $roles = collect($request->get('roles'))
                ->filter(function ($checked, $roleId) {
                    // Only sync if checked is true and roleId is a positive integer
                    return $checked && is_numeric($roleId) && intval($roleId) > 0;
                })
                ->keys()
                ->map(function ($roleId) {
                    return intval($roleId);
                })
                ->toArray();
            $model->roles()->sync($roles);
        }
    }

    public function actions(NovaRequest $request): array
    {
        return [
            new \App\Nova\Actions\AssignRolesToPermission,
        ];
    }
} 