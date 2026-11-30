<?php

namespace Marshmallow\NovaActivity\Http\Controllers;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Marshmallow\NovaActivity\Models\NovaActivity;

class RunCustomActionController
{
    public function __invoke($activity_id, Request $request)
    {
        $comment = NovaActivity::find($activity_id);
        $action = json_decode($request->action, true);
        $class = Arr::get($action, 'class');

        // The class is only called when the token of the action, which the
        // field definition created, holds the same class.
        try {
            $token_class = Crypt::decryptString((string) Arr::get($action, 'token'));
        } catch (DecryptException $exception) {
            abort(403);
        }

        abort_unless(
            $comment && is_string($class) && $class === $token_class && method_exists($class, 'handle'),
            403
        );

        $class::handle(
            $comment,
            Arr::except($action, 'token'),
        );

        return response()->json([
            'status' => 'success',
        ]);
    }
}
