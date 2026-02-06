<?php

namespace Core;

/**
 * API Router for REST endpoints
 */
class Router
{
    protected array $routes = [];
    protected Request $request;
    protected Response $response;

    public function __construct(Request $request, Response $response)
    {
        $this->request = $request;
        $this->response = $response;
    }

    // TODO: Implement route registration (get, post, put, delete, register, etc.)
    // TODO: Implement request dispatching and controller invocation
}

