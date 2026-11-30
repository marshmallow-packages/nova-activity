<?php

namespace Marshmallow\NovaActivity;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;

class Mention
{
    /**
     * The model of a mention as it is sent to the browser. The browser sends
     * it back when a comment is created. The token proves that the class and
     * key were set by the field definition.
     */
    public static function forBrowser(Model $model): array
    {
        $reference = [
            'class' => get_class($model),
            'key' => $model->getKey(),
        ];

        return array_merge($reference, [
            'token' => Crypt::encryptString(json_encode($reference)),
        ]);
    }

    /**
     * The model of a mention as it is stored, or null when the model that
     * came back from the browser was not created by the field definition.
     */
    public static function fromBrowser($model): ?array
    {
        if (!is_array($model)) {
            return null;
        }

        try {
            $reference = json_decode(Crypt::decryptString((string) Arr::get($model, 'token')), true);
        } catch (DecryptException $exception) {
            return null;
        }

        if (!is_array($reference) || !static::isModelClass(Arr::get($reference, 'class'))) {
            return null;
        }

        return [
            'class' => $reference['class'],
            'key' => Arr::get($reference, 'key'),
        ];
    }

    public static function isModelClass($class): bool
    {
        return is_string($class) && is_subclass_of($class, Model::class);
    }
}
