<?php

class Response
{
    public static function send($status, $msg, $data=[], $code=200)
    {
        http_response_code($code);   //send status code

        echo json_encode([           //converts array to json
            "status" => $status,
            "message" => $msg,
            "data" =>$data
        ]);
    }
}
?>