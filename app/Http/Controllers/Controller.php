<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function response(mixed $data, string $type, string $title, ?string $body = null): array
    {
        return [
            'data' => $data,
            'message' => [
                'type' => $type,
                'title' => $title,
                'body' => $body,
            ],
        ];
    }
}
