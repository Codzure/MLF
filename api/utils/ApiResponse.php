<?php
/**
 * API Response Utility Class
 * Standardizes API responses for Mwea LFC Foundation
 */

class ApiResponse {
    
    public static function success($data = null, $message = 'Success', $code = 200) {
        http_response_code($code);
        return json_encode([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_PRETTY_PRINT);
    }
    
    public static function error($message = 'Error', $code = 400, $details = null) {
        http_response_code($code);
        return json_encode([
            'status' => 'error',
            'message' => $message,
            'details' => $details,
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_PRETTY_PRINT);
    }
    
    public static function notFound($message = 'Resource not found') {
        return self::error($message, 404);
    }
    
    public static function unauthorized($message = 'Unauthorized access') {
        return self::error($message, 401);
    }
    
    public static function serverError($message = 'Internal server error') {
        return self::error($message, 500);
    }
    
    public static function validation($errors) {
        return self::error('Validation failed', 422, $errors);
    }
}
?>
