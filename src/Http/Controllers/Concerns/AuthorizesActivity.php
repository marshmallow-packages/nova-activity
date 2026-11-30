<?php

namespace Marshmallow\NovaActivity\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Laravel\Nova\Nova;
use Marshmallow\NovaActivity\Models\NovaActivity;

trait AuthorizesActivity
{
    /**
     * Find the activity and make sure the user may view the resource that
     * the activity belongs to.
     */
    protected function findAuthorizedActivity($activity_id, Request $request): NovaActivity
    {
        $activity = NovaActivity::findOrFail($activity_id);

        // Nova resolves models without global scopes, so do the same here.
        $model = $activity->novaActivity()->withoutGlobalScopes()->first();
        abort_if(is_null($model), 404);

        $resource = Nova::resourceForModel(get_class($model));
        abort_if(is_null($resource), 403);

        (new $resource($model))->authorizeToView($request);

        return $activity;
    }
}
