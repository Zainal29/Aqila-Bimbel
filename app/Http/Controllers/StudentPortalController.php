<?php

namespace App\Http\Controllers;

use App\Services\SessionOperationsService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StudentPortalController extends Controller
{
    public function __construct(
        private readonly SessionOperationsService $sessionService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $pendaftarans = DB::table('pendaftarans')
            ->join('paket_belajars', 'paket_belajars.id', '=', 'pendaftarans.paket_belajar_id')
            ->where('pendaftarans.siswa_user_id', $user->id)
            ->select('pendaftarans.*', 'paket_belajars.nama_paket', 'paket_belajars.jenjang', 'paket_belajars.metode_belajar', 'paket_belajars.mode_layanan')
            ->orderByDesc('pendaftarans.created_at')
            ->get();

        $jadwals = DB::table('jadwal_siswas')
            ->join('jadwals', 'jadwals.id', '=', 'jadwal_siswas.jadwal_id')
            ->leftJoin('mentors', 'mentors.id', '=', 'jadwals.mentor_id')
            ->leftJoin('users as mentor_users', 'mentor_users.id', '=', 'mentors.user_id')
            ->where('jadwal_siswas.siswa_user_id', $user->id)
            ->select('jadwals.*', 'mentor_users.name as mentor_name')
            ->orderByDesc('jadwals.waktu_mulai')
            ->get();

        $disputes = DB::table('session_disputes')
            ->where('raised_by_user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return view('app.dashboard', [
            'user' => $user,
            'pendaftarans' => $pendaftarans,
            'jadwals' => $jadwals,
            'disputes' => $disputes,
        ]);
    }

    public function requestScheduleChange(Request $request, int $jadwalId): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $enrolled = DB::table('jadwal_siswas')
            ->where('jadwal_id', $jadwalId)
            ->where('siswa_user_id', $user->id)
            ->exists();

        if (! $enrolled) {
            abort(403, 'Anda tidak terdaftar pada jadwal ini.');
        }

        $validated = $request->validate([
            'request_type' => ['required', 'in:reschedule,weather_online'],
            'waktu_baru' => ['nullable', 'date'],
            'alasan' => ['required', 'string', 'max:1000'],
        ]);

        try {
            $result = $this->sessionService->requestStudentScheduleChange(
                $jadwalId,
                (int) $user->id,
                $validated['request_type'],
                isset($validated['waktu_baru']) ? Carbon::parse($validated['waktu_baru']) : null,
                $validated['alasan']
            );
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->withErrors(['schedule_change' => $e->getMessage()]);
        }

        if ($request->expectsJson()) {
            return response()->json(['data' => $result]);
        }

        return back()->with('status', $result['warning']);
    }

    public function submitDispute(Request $request, int $jadwalId): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $enrolled = DB::table('jadwal_siswas')
            ->where('jadwal_id', $jadwalId)
            ->where('siswa_user_id', $user->id)
            ->exists();

        if (! $enrolled) {
            abort(403, 'Anda tidak terdaftar pada jadwal ini.');
        }

        $validated = $request->validate([
            'alasan_komplain' => ['required', 'string', 'max:1500'],
            'bukti_komplain' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $buktiPath = $request->hasFile('bukti_komplain')
            ? $request->file('bukti_komplain')->store("disputes/{$jadwalId}", (string) config('bimbel.private_disk', 'private'))
            : null;

        try {
            $disputeId = DB::transaction(function () use ($jadwalId, $user, $validated, $buktiPath): int {
                $jadwal = DB::table('jadwals')->where('id', $jadwalId)->lockForUpdate()->first();

                if (! $jadwal || $jadwal->session_status !== 'selesai') {
                    throw new RuntimeException('Komplain hanya dapat diajukan setelah sesi berstatus selesai.');
                }

                if ($jadwal->dispute_deadline && now()->greaterThan(Carbon::parse($jadwal->dispute_deadline))) {
                    throw new RuntimeException('Batas waktu komplain escrow 24 jam telah berakhir.');
                }

                $existing = DB::table('session_disputes')->where('jadwal_id', $jadwalId)->exists();
                if ($existing) {
                    throw new RuntimeException('Komplain untuk sesi ini sudah pernah diajukan.');
                }

                $id = DB::table('session_disputes')->insertGetId([
                    'jadwal_id' => $jadwalId,
                    'raised_by_user_id' => $user->id,
                    'alasan_komplain' => $validated['alasan_komplain'],
                    'bukti_komplain_path' => is_string($buktiPath) ? $buktiPath : null,
                    'status' => 'open',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('payout_items')
                    ->where('jadwal_id', $jadwalId)
                    ->where('escrow_status', 'pending_settlement')
                    ->update([
                        'escrow_status' => 'disputed',
                        'updated_at' => now(),
                    ]);

                return $id;
            });
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->withErrors(['dispute' => $e->getMessage()]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Komplain escrow berhasil diajukan. Dana sesi dibekukan untuk mediasi Admin.',
                'data' => ['dispute_id' => $disputeId],
            ], 201);
        }

        return back()->with('status', 'Komplain escrow berhasil diajukan. Dana sesi dibekukan untuk mediasi Admin.');
    }
}
