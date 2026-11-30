<?php

namespace Marshmallow\NovaActivity\Http\Controllers;

use Illuminate\Http\Request;
use Marshmallow\NovaActivity\Http\Controllers\Concerns\AuthorizesActivity;
use Marshmallow\NovaActivity\Events\QuickReplyChanged;

class SetQuickReplyController
{
    use AuthorizesActivity;

    public function __invoke($activity_id, Request $request)
    {
        $activity = $this->findAuthorizedActivity($activity_id, $request);
        $meta = $activity->meta;
        $meta['quick_replies']['user_' . $request->user()->id] = $request->quick_reply;
        $activity->update([
            'meta' => $meta,
        ]);

        event(new QuickReplyChanged($activity, $request->user()));
    }
}
