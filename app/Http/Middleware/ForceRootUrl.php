<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class ForceRootUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $rootUrl = $request->getSchemeAndHttpHost();

        URL::forceRootUrl($rootUrl);
        config(['filesystems.disks.public.url' => $rootUrl.'/storage']);
        Storage::forgetDisk('public');

        return $next($request);
    }
}
