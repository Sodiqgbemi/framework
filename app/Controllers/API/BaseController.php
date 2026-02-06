<?php

namespace App\Controllers\API;

use Core\Database;
use Core\Request;
use Core\Response;

/**
 * Base API Controller
 */
abstract class BaseController
{
    protected Database $db;
    protected Request $request;
    protected Response $response;

    public function __construct(Database $db, Request $request, Response $response)
    {
        $this->db = $db;
        $this->request = $request;
        $this->response = $response;
    }

    // TODO: Implement common API controller methods (auth checks, validation, etc.)

    /**
     * Validate request data
     */
    protected function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;
            $fieldErrors = [];

            foreach (explode('|', $fieldRules) as $rule) {
                if (str_contains($rule, ':')) {
                    [$rule, $param] = explode(':', $rule);
                } else {
                    $param = null;
                }

                if ($rule === 'required' && empty($value)) {
                    $fieldErrors[] = "{$field} is required";
                } elseif ($rule === 'email' && $value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $fieldErrors[] = "{$field} must be a valid email";
                } elseif ($rule === 'min' && $value && strlen($value) < (int)$param) {
                    $fieldErrors[] = "{$field} must be at least {$param} characters";
                } elseif ($rule === 'max' && $value && strlen($value) > (int)$param) {
                    $fieldErrors[] = "{$field} must not exceed {$param} characters";
                } elseif ($rule === 'numeric' && $value && !is_numeric($value)) {
                    $fieldErrors[] = "{$field} must be numeric";
                }
            }

            if (!empty($fieldErrors)) {
                $errors[$field] = $fieldErrors;
            }
        }

        return $errors;
    }

    /**
     * Log activity
     */
    protected function log(string $message, string $level = 'info'): void
    {
        $logFile = BASE_PATH . '/storage/logs/' . date('Y-m-d') . '.log';
        if (!is_dir(dirname($logFile))) {
            mkdir(dirname($logFile), 0755, true);
        }
        $logMessage = '[' . date('H:i:s') . '] [' . strtoupper($level) . '] ' . $message . PHP_EOL;
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
}
