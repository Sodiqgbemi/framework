<?php

namespace Core;

/**
 * HTTP Response Handler for REST API
 */
class Response
{
    protected int $statusCode = 200;
    protected array $headers = [];

    public function __construct()
    {
        // TODO: Set default headers and CORS configuration
    }

    // TODO: Implement response methods (json, success, error, paginated, created, updated, deleted, etc.)


    /**
     * Send updated response
     */
    public function updated(array $data, string $message = 'Resource updated'): void
    {
        $this->success($data, $message, 200);
    }

    /**
     * Send deleted response
     */
    public function deleted(string $message = 'Resource deleted'): void
    {
        $this->success([], $message, 200);
    }

    /**
     * Send unauthorized response
     */
    public function unauthorized(string $message = 'Unauthorized'): void
    {
        $this->error($message, [], 401);
    }

    /**
     * Send forbidden response
     */
    public function forbidden(string $message = 'Forbidden'): void
    {
        $this->error($message, [], 403);
    }

    /**
     * Send not found response
     */
    public function notFound(string $message = 'Not Found'): void
    {
        $this->error($message, [], 404);
    }

}