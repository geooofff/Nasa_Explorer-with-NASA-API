<?php
/**
 * Error Handler for NASA Explorer
 * Comprehensive error logging and display
 * 
 * @author NASA Explorer Team
 */

// Error reporting settings
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_log.txt');

/**
 * Log API errors
 * @param string $message Error message
 * @param array $context Additional context
 */
function logAPIError(string $message, array $context = []): void {
    $logEntry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'message' => $message,
        'context' => $context,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
    ];
    
    $logFile = __DIR__ . '/api_errors.log';
    file_put_contents($logFile, json_encode($logEntry) . PHP_EOL, FILE_APPEND);
}

/**
 * Display user-friendly error message
 * @param string $message Error message
 * @param string $type Error type (error, warning, info)
 * @return string HTML error message
 */
function showError(string $message, string $type = 'error'): string {
    $icons = [
        'error' => '❌',
        'warning' => '⚠️',
        'info' => 'ℹ️'
    ];
    
    $icon = $icons[$type] ?? '❌';
    $class = $type === 'error' ? 'error-message' : ($type === 'warning' ? 'warning-message' : 'info-message');
    
    return "<div class='{$class}'>
                <span style='font-size: 1.2rem; margin-right: 10px;'>{$icon}</span>
                <span>" . htmlspecialchars($message) . "</span>
            </div>";
}

/**
 * Handle fatal errors
 */
function handleFatalError(): void {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        logAPIError('Fatal Error', $error);
        echo showError('An unexpected error occurred. Please try again later.', 'error');
    }
}
register_shutdown_function('handleFatalError');

/**
 * Custom exception handler
 * @param Throwable $exception
 */
function handleException(Throwable $exception): void {
    logAPIError('Exception: ' . $exception->getMessage(), [
        'file' => $exception->getFile(),
        'line' => $exception->getLine(),
        'trace' => $exception->getTraceAsString()
    ]);
    echo showError('An error occurred: ' . $exception->getMessage(), 'error');
}
set_exception_handler('handleException');
?>