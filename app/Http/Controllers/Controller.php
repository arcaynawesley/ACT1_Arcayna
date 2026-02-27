<?php

namespace App\Http\Controllers;

abstract class Controller
{
    
    protected function notify(string $message, string $type = 'success')
    {
        session()->flash('notification', [
            'message' => $message,
            'type' => $type
        ]);
    }

    protected function apiResponse($data = [], string $message = 'Success', int $status = 200)
    {
        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data
        ], $status);
    }

    protected function logActivity(string $action, array $details = [])
    {
        \Log::info("Arcayna Project Activity: {$action}", $details);
    }

    protected function errorResponse(string $message = 'Something went wrong.', int $status = 400)
    {
        return $this->apiResponse([], $message, $status);
    }
}