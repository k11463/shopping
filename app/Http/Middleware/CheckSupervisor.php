<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Supervisor;

class CheckSupervisor
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 檢查是否登入以及登入的model是否為管理員(supervisor)
        if (!$request->user() || !$request->user() instanceof Supervisor) {
            return response()->json(['message' => '權限不足，只有管理員可以操作'], 403);
        }

        return $next($request);
    }
}
