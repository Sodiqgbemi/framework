<?php

namespace Core;

/**
 * HTTP Request Handler for REST API
 */
class Request
{
    protected array $data;
    protected string $method;
    protected string $path;
    protected array $headers;
    protected array $query;

    public function __construct()
    {
        // TODO: Parse request method, path, headers, body, and query parameters
    }

    // TODO: Implement request accessor methods (getMethod, getPath, data, query, header, etc.)
}

