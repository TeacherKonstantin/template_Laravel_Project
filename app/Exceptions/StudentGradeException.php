<?php

namespace App\Exceptions;

use Exception;

class StudentGradeException extends Exception
{
    public function render($request)
    {
        return response()->json([
            'success' => false,
            'message' => 'you dont have access rights to this operation',
            'error_type' => 'Rules Error'
        ], 400);

    }
}
