<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Mentor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateDocumentController extends Controller
{
    public function __invoke(Request $request, Mentor $mentor, string $type): StreamedResponse
    {
        $user = $request->user();

        if ($user === null) {
            abort(403);
        }

        $isAdmin = $user->hasRole(UserRole::Admin->value) || $user->role === UserRole::Admin;
        $isOwner = $mentor->user_id === $user->id;

        if (! $isAdmin && ! $isOwner) {
            abort(403);
        }

        $path = match ($type) {
            'cv' => $mentor->dokumen_cv_path,
            'ijazah' => $mentor->dokumen_ijazah_path,
            default => abort(404),
        };

        $disk = (string) config('bimbel.private_disk', 'private');

        if ($path === '' || ! Storage::disk($disk)->exists($path)) {
            abort(404);
        }

        return Storage::disk($disk)->response($path);
    }
}
