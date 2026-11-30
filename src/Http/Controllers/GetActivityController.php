<?php

namespace Marshmallow\NovaActivity\Http\Controllers;

use Laravel\Nova\Nova;
use Illuminate\Http\Request;
use Marshmallow\NovaActivity\Resources\NovaActivityCollection;

class GetActivityController
{
    public function __invoke($resourceName, $resourceId, Request $request)
    {
        $resource = Nova::resourceForKey($resourceName);
        abort_if(is_null($resource), 404);
        $model = $resource::newModel()->findOrFail($resourceId);
        (new $resource($model))->authorizeToView($request);
        return new NovaActivityCollection(
            $model->novaActivity
        );
    }
}
