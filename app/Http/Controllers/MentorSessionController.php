<?php

namespace App\Http\Controllers;

use App\Services\SessionOperationsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MentorSessionController extends Controller
{
    public function __construct(
        private readonly SessionOperationsService $sessionService
    ) {}

    public function index(Request $request): View
    {
        $mentor = DB::table('mentors')->where('user_id', $request->user()->id)->first();
        $jadwals = collect();
        $payouts = collect();

        if ($mentor) {
            $jadwals = DB::table('jadwals')
                ->where('mentor_id', $mentor->id)
                ->orderByDesc('waktu_mulai')
                ->get();

            $payouts = DB::table('payout_items')
                ->where('mentor_id', $mentor->id)
                ->orderByDesc('created_at')
                ->get();
        }

        return view('staf.mentor', [
            'user' => $request->user(),
            'mentor' => $mentor,
            'jadwals' => $jadwals,
            'payouts' => $payouts,
        ]);
    }

    public function respondOrder(Request $request, int $jadwalId): JsonResponse
    {
        $mentorId = DB::table('mentors')->where('user_id', $request->user()->id)->value('id');
        if (! $mentorId) {
            abort(403, 'Profil mentor tidak ditemukan.');
        }

        $validated = $request->validate([
            'action' => ['required', 'in:accept,reject'],
        ]);

        $result = $this->sessionService->respondToDispatch(
            $jadwalId,
            (int) $mentorId,
            $validated['action'] === 'accept'
        );

        return response()->json(['data' => $result]);
    }

    public function updateMilestone(Request $request, int $jadwalId): JsonResponse
    {
        $mentorId = DB::table('mentors')->where('user_id', $request->user()->id)->value('id');
        if (! $mentorId) {
            abort(403, 'Profil mentor tidak ditemukan.');
        }

        $validated = $request->validate([
            'milestone' => ['required', 'in:berangkat,tiba,berlangsung,selesai'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'fallback_photo' => ['nullable', 'image', 'max:4096'],
            'catatan_materi' => ['nullable', 'string', 'max:2000'],
            'foto_dokumentasi' => ['nullable', 'image', 'max:4096'],
        ]);

        $fallbackPath = $request->hasFile('fallback_photo')
            ? $request->file('fallback_photo')->store('private/geofence-fallback')
            : null;

        $docPath = $request->hasFile('foto_dokumentasi')
            ? $request->file('foto_dokumentasi')->store('private/session-docs')
            : null;

        $result = $this->sessionService->recordSessionMilestone(
            $jadwalId,
            (int) $mentorId,
            $validated['milestone'],
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            is_string($fallbackPath) ? $fallbackPath : null,
            $validated['catatan_materi'] ?? null,
            is_string($docPath) ? $docPath : null
        );

        return response()->json(['data' => $result]);
    }
}
