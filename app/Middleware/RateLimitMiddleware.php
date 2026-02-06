<?php

namespace App\Middleware;

use Core\Request;
use Core\Response;

/**
 * Rate Limit Middleware
 */
class RateLimitMiddleware
{
    protected int $maxRequests = 100;
    protected int $windowSeconds = 3600;

    // TODO: Implement rate limiting logic
}
