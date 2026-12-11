<?php

namespace App\Http\Responses;

use App\Enums\UserRole;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): Response
    {
        if ($request->wantsJson()) {
            return new JsonResponse(['two_factor' => false], 200);
        }

        $user = $request->user();

        // Hapus intended URL lama di session agar tidak nyangkut ke route role sebelumnya
        $request->session()->forget('url.intended');

        $roleValue = $user?->role instanceof UserRole
            ? $user->role->value
            : (string) $user?->role;

        $targetUrl = match (true) {
            $user?->hasRole(UserRole::Admin->value) || $roleValue === UserRole::Admin->value => route('admin.dashboard'),
            $user?->hasRole(UserRole::Mentor->value) || $roleValue === UserRole::Mentor->value => route('mentor.dashboard'),
            $user?->hasRole(UserRole::Siswa->value) || $roleValue === UserRole::Siswa->value => route('siswa.dashboard'),
            default => route('dashboard'),
        };

        return redirect()->to($targetUrl);
    }
}