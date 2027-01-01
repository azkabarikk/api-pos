<?php

Namespace App\Helpers;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Pest\Mutate\Mutators\Visibility\FunctionProtectedToPrivate;

class ApiResponse{
    public static function success(
        JsonResource|array|null $data=null,
        string $massage = 'Success',
        int $status = Response::HTTP_OK
    ) {
        return response()-> json([
            'success' => true,
            'massage' => $massage,
            'data' => $data
        ], $status);
    }

    public static function error(
       string $massage,
       int $status = Response::HTTP_BAD_REQUEST,
       array $errors = []
    ) {
        return response()-> json([
            'success' => false,
            'massage' => $massage,
            'errors' => $errors
        ], $status);
    }
}
