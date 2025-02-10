<?php
// A simple function to format dates


    // This method now uses the trait
     function apiResponse($statusCode,$status, $message, $data = [])
    {
        $data = is_array($data) ? $data : (array) $data;
        return response()->json([
            'status_code' => $statusCode,
            'status' => $status,  
            'message' => $message,
            'data' => $data  
        ],$statusCode);
    }