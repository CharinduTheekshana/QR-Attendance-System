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

        if (! str_starts_with($payload, '/')
            && ! str_starts_with($payload, 'http://')
            && ! str_starts_with($payload, 'https://')) {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Invalid QR payload format.',
            ], 422);
        }

        $tempRequest = Request::create($payload, 'GET');
        if (! URL::hasValidSignature($tempRequest, absolute: false)) {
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
