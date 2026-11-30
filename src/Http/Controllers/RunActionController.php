<?php

namespace Marshmallow\NovaActivity\Http\Controllers;

use Illuminate\Http\Request;
use Marshmallow\NovaActivity\Http\Controllers\Concerns\AuthorizesActivity;

class RunActionController
{
    use AuthorizesActivity;

    public function __invoke($activity_id, Request $request)
    {
        $comment = $this->findAuthorizedActivity($activity_id, $request);
        $comment->runAction($request->action);
    }
}
