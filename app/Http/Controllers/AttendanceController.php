<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Lecture;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function scanPage(): View
    {
        return view('attendance.scan');
    }

    public function confirm(Request $request): JsonResponse
    {
        $payload = trim((string) $request->input('payload', ''));
        if ($payload === '') {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Missing QR payload.',
            ], 422);
        }

        // Some mobile scanners (notably on iOS) may inject line breaks/spaces.
        $payload = preg_replace('/\s+/', '', $payload) ?? $payload;

        $payload = html_entity_decode($payload, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $candidates = [$payload];

        if (preg_match('#^https?://#i', $payload) === 1) {
            $parts = parse_url($payload);
            $path = $parts['path'] ?? null;
            $query = $parts['query'] ?? null;

            if ($path) {
                $candidates[] = $path . ($query ? ('?' . $query) : '');
            }
        }

        if (! str_starts_with($payload, '/') && str_contains($payload, '/attendance/confirm')) {
            $pathStart = strpos($payload, '/attendance/confirm');
            if ($pathStart !== false) {
                $candidates[] = substr($payload, $pathStart);
            }
        }

        if (str_starts_with($payload, 'attendance/confirm')) {
            $candidates[] = '/' . $payload;
        }

        if (preg_match('#^[a-z0-9.-]+(?::\d+)?/#i', $payload) === 1) {
            $candidates[] = 'http://' . $payload;
        }

        $candidatePayloads = array_values(array_filter(array_unique($candidates), static function ($value) {
            return is_string($value) && $value !== '';
        }));

        $tempRequest = null;

        foreach ($candidatePayloads as $candidatePayload) {
            $candidateRequest = Request::create($candidatePayload, 'GET');

            if (URL::hasValidSignature($candidateRequest, absolute: false)
                || URL::hasValidSignature($candidateRequest, absolute: true)) {
                $tempRequest = $candidateRequest;
                break;
            }
        }

        // Fallback validation for tokenized QR payloads (more robust across mobile scanners).
        if (! $tempRequest) {
            foreach ($candidatePayloads as $candidatePayload) {
                $candidateRequest = Request::create($candidatePayload, 'GET');
                $lectureId = (string) $candidateRequest->query('lecture', '');
                $expires = (int) $candidateRequest->query('expires', 0);
                $token = (string) $candidateRequest->query('token', '');

                if ($lectureId === '' || $expires <= 0 || $token === '') {
                    continue;
                }

                if (now()->timestamp > $expires) {
                    continue;
                }

                $expectedToken = hash_hmac('sha256', $lectureId . '|' . $expires, (string) config('app.key'));
                if (hash_equals($expectedToken, $token)) {
                    $tempRequest = $candidateRequest;
                    break;
                }
            }
        }

        if (! $tempRequest) {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Expired or invalid QR code.',
            ], 403);
        }

        $lectureId = $tempRequest->query('lecture');
        if (! $lectureId) {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Missing lecture data.',
            ], 422);
        }

        $lecture = Lecture::findOrFail($lectureId);

        $student = Auth::user()->student;
        if (! $student) {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Student profile not found.',
            ], 403);
        }

        $now = now();
        // Only accept scans during the lecture plus a 15 minute grace period.
        $start = Carbon::parse($lecture->date->format('Y-m-d') . ' ' . $lecture->start_time);
        $end = Carbon::parse($lecture->date->format('Y-m-d') . ' ' . $lecture->end_time)->addMinutes(15);

        if ($now->lt($start) || $now->gt($end)) {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Outside lecture time window.',
            ], 403);
        }

        $attendance = Attendance::firstOrCreate(
            ['student_id' => $student->id, 'lecture_id' => $lecture->id],
            [
                'scanned_at' => $now,
                'student_name' => $student->user->name,
                'lecture_title' => $lecture->title,
                'lecture_date' => $lecture->date,
            ]
        );

        return response()->json([
            'status' => 'success',
            'success' => true,
            'message' => $attendance->wasRecentlyCreated ? 'Attendance recorded successfully!' : 'Attendance already recorded for this lecture.',
        ], 200);
    }
}
