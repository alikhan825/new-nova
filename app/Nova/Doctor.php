<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Panel;
use Laravel\Nova\Resource;
use Illuminate\Contracts\Database\Eloquent\Builder;

class Doctor extends Resource
{
    public static $model = \App\Models\Doctor::class;
    public static $title = 'name';
    public static $search = ['name'];

    public static function indexQuery(NovaRequest $request, Builder $query): Builder
    {
        $user = $request->user();
        if (
            (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) ||
            $user->can('edit another users doctors') ||
            $user->can('delete another users doctors') ||
            $user->can('manage doctors without membership') ||
            $user->can('rate doctors') ||
            $user->can('manage doctors') ||
            $user->can('favorite doctors') ||
            $user->can('view doctor metrics')
        ) {
            return $query->with(['specialties', 'lien_types', 'offered_languages', 'listings']);
        }
        return $query->where('created_by', $user->id)->with(['specialties', 'lien_types', 'offered_languages', 'listings']);
    }

    public static function relatableQuery(NovaRequest $request, Builder $query): Builder
    {
        $parentId = $request->findModelQuery($request->resourceId)->getModel()->user_id ?? $request->user()->id;
        return $query->where('created_by', $parentId);
    }

    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Managed By', 'parent', User::class),
            Text::make('Name')->sortable()->rules('required')->required(),
            Trix::make('Bio', 'description')->rules('required')->required(),
            new Panel('Other Information', $this->otherDetails()),
            new Panel('Social Information', $this->socialFields()),
        ];
    }

    private function otherDetails(): array
    {
        return [
            BelongsToMany::make('Specialties', 'specialties', Specialty::class),
            BelongsToMany::make('Lien Types', 'lien_types', LienType::class),
            BelongsToMany::make('Languages', 'offered_languages', Language::class),
            BelongsToMany::make('Listings', 'listings', Listing::class),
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

    public function cards(NovaRequest $request): array
    {
        return [];
    }

    public function filters(NovaRequest $request): array
    {
        return [];
    }

    public function lenses(NovaRequest $request): array
    {
        return [];
    }

    public function actions(NovaRequest $request): array
    {
        return [];
    }
}
