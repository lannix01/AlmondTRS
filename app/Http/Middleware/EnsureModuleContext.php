<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuleContext
{
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $activeModule = (string) $request->session()->get('active_module');

        if ($activeModule !== strtoupper($module)) {
            return redirect()
                ->route('dashboard')
                ->with('status', 'Select the '.strtolower($module).' module from the switcher before continuing.');
        }

        return $next($request);
    }
}
