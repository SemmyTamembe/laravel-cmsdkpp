<?php

namespace App\Http\Middleware;

use App\Support\PortalSharedData;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AppendPortalSharedData
{
    public function __construct(private PortalSharedData $sharedData)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $response instanceof JsonResponse) {
            return $response;
        }

        $payload = $response->getData(true);

        if (! is_array($payload)) {
            return $response;
        }

        $response->setData(array_merge($payload, $this->sharedData->make()));

        return $response;
    }
}