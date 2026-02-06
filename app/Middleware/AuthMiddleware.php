<?php

namespace App\Middleware;

use Core\Request;
use Core\Response;

/**
 * Authentication Middleware
 */
class AuthMiddleware
{
    protected Request $request;
    protected Response $response;

    public function __construct(Request $request, Response $response)
    {
        $this->request = $request;
        $this->response = $response;
    }

    // TODO: Implement token verification and authentication logic
}
