<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    protected function success(array $data = [], string $message = 'Succès', int $status = 200)
    {
        return response()->json(array_merge([
            'success' => true,
            'message' => $message,
        ], $data ? ['data' => $data] : []), $status);
    }

    protected function error(string $message, int $status = 400, array $data = [])
    {
        return response()->json(array_merge([
            'success' => false,
            'message' => $message,
        ], $data ? ['data' => $data] : []), $status);
    }
}
