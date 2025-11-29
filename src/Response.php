<?php

namespace StoreKeeper;

class Response
{
    public static function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    public static function success($message = 'Success', $data = null)
    {
        return [
            'success' => true,
            'message' => $message,
            'data' => $data
        ];
    }

    public static function error($message = 'Error', $statusCode = 400)
    {
        return [
            'success' => false,
            'message' => $message,
            'statusCode' => $statusCode
        ];
    }

    public static function unauthorized($message = 'Unauthorized')
    {
        return self::error($message, 401);
    }

    public static function forbidden($message = 'Forbidden')
    {
        return self::error($message, 403);
    }

    public static function notFound($message = 'Not found')
    {
        return self::error($message, 404);
    }
}
