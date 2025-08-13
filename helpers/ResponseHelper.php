<?php

class ResponseHelper {
    public static function sendResponse($success, $message, $data = null, $error = null) {
        $response = [
            "success" => $success,
            "message" => $message,
        ];

        if ($data !== null) {
            $response["data"] = $data;
        }

        if ($error !== null) {
            $response["error"] = $error;
        }

        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
?>