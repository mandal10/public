<?php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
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
     function getS3urls($file)
    {
        if (isset($file)) {
            $url = Storage::disk('s3')->url($file);
        } else {
            $url = null;
        }
        return $url;
    }
    function whatsappSeandMessage($mob,$templetId,$variables=[],$media = ""){
        $data = [
            'app-key' => '670e44d7-e6f5-4e86-9b83-3bfdb2fd3a24',
            'auth-key' => '07374a2fde22a493f6f4e5a5c00ba10e7414b4ad06390b1e68',
            'device_id' => '67175381c1010bcbd78fb8ed',
            'destination_number' => $mob,
            'template_id' => $templetId,
            "variables"=>$variables,
            "media"=>$media, 
           
        ];
        $response = Http::post('https://web.wabridge.com/api/createmessage',$data);
        return $response;
    }