<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\EmployeeStatus;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    /** Setiap admin wajib punya data pegawai, aturan nonaktif berlaku sama untuk admin dan pegawai. */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            $employee = $user->employee()->withTrashed()->first();

            if (! $employee || $employee->trashed() || $employee->status !== EmployeeStatus::Active) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda sudah tidak aktif. Hubungi administrator.',
                ]);
            }
        }

        return $next($request);
    }
}
