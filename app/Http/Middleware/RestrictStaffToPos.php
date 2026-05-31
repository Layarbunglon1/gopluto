<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RestrictStaffToPos
{
    private function isPosStaff(): bool
    {
        $user = Auth::guard('web')->user();

        if (is_null($user) || is_null($user->admin_id) || is_null($user->role)) {
            return false;
        }

        $permissions = json_decode($user->role->permissions, true);

        if (!is_array($permissions) || !in_array('POS', $permissions, true)) {
            return false;
        }

        $roleName = Str::lower((string) optional($user->role)->name);
        $unexpectedPermissions = array_diff($permissions, ['Dashboard', 'POS']);

        return Str::contains($roleName, 'pos') || empty($unexpectedPermissions);
    }

    public function handle($request, Closure $next)
    {
        if (!$this->isPosStaff()) {
            return $next($request);
        }

        $routeName = optional($request->route())->getName();
        $allowedPatterns = [
            'user.dashboard',
            'user.pos',
            'user.pos.payments',
            'user.pos.payment',
            'user.song.requests*',
            'user.pos.placeOrder',
            'user.pos.shippingCharge',
            'user.pos.timeframes',
            'user.add.cart',
            'user.cart.*',
            'user.customer.copy',
            'user.kitchen.copy',
            'user.token.no',
            'user.customer.name',
            'user.edit.profile',
            'user.update.profile',
            'user.change.password',
            'user.update.password',
            'user.logout',
            'user.theme.change',
        ];

        foreach ($allowedPatterns as $pattern) {
            if (Str::is($pattern, (string) $routeName)) {
                return $next($request);
            }
        }

        session()->flash('warning', 'Akun staf POS hanya dapat mengakses halaman POS.');

        return redirect()->route('user.pos');
    }
}