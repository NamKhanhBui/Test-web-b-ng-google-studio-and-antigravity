<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vui lòng đăng nhập bằng tài khoản Quản trị viên để tiếp tục.');
        }

        $user = Auth::user();
        if (!$user->isAdmin() || !$user->is_active) {
            abort(403, 'Bạn không có quyền truy cập khu vực Quản trị Admin.');
        }

        return $next($request);
    }
}
