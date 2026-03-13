<?php namespace App\helper;

class Response{
    public static function success($data, $message = "Success", $code = 200){
        return response()->json([
            "status"=> "success",
            "message"=> $message,
            "data"=> $data
        ], $code);
    }

    public static function error($message = "Error",$error = null, $code = 500){
        return response()->json([
            "status"=> "error",
            "message"=> $message,
            "errors" => $error
        ], $code);
    }
}