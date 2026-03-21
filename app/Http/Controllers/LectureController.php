<?php

namespace App\Http\Controllers;

use App\Models\Lecture;
use BadMethodCallException;
use BaconQrCode\Exception\RuntimeException as BaconRuntimeException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Spatie\Image\Image;
use Spatie\ImageOptimizer\OptimizerChainFactory;
use Throwable;

class LectureController extends Controller
{
    public function index(): View
    {
        $lectures = Lecture::where('lecturer_id', Auth::id())
            ->latest('date')
            ->paginate(10);

        return view('lectures.index', compact('lectures'));
    }

    public function create(): View
    {
        return view('lectures.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        Lecture::create($data + ['lecturer_id' => Auth::id()]);

        return redirect()->route('lectures.index')->with('status', 'Lecture saved.');
    }

    public function edit(Lecture $lecture): View
    {
        $this->authorizeLecture($lecture);

        return view('lectures.edit', compact('lecture'));
    }

    public function update(Request $request, Lecture $lecture): RedirectResponse
    {
        $this->authorizeLecture($lecture);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $lecture->update($data);

        return redirect()->route('lectures.index')->with('status', 'Lecture updated.');
    }

    public function destroy(Lecture $lecture): RedirectResponse
    {
        $this->authorizeLecture($lecture);
        $lecture->delete();

        return redirect()->route('lectures.index')->with('status', 'Lecture removed.');
    }

    public function showQr(Lecture $lecture): View
    {
        $this->authorizeLecture($lecture);

        $signedUrl = $this->generateSignedAttendanceUrl($lecture);
        $qrSvg = QrCode::size(260)->generate($signedUrl);

        return view('lectures.qr', compact('lecture', 'qrSvg', 'signedUrl'));
    }

    public function downloadQr(Lecture $lecture)
    {
        $this->authorizeLecture($lecture);

        $signedUrl = $this->generateSignedAttendanceUrl($lecture);
        $tmpDirectory = storage_path('app/tmp');
        $filename = 'lecture-' . $lecture->id . '-' . Str::random(8) . '.png';
        $tmpPath = $tmpDirectory . DIRECTORY_SEPARATOR . $filename;

        if (! is_dir($tmpDirectory)) {
            mkdir($tmpDirectory, 0755, true);
        }

        try {
            QrCode::format('png')->size(400)->generate($signedUrl, $tmpPath);

            try {
                Image::load($tmpPath)->save();
                OptimizerChainFactory::create()->optimize($tmpPath);
            } catch (Throwable $optimizeException) {
                // Continue with the unoptimized file if any optimization dependency is missing.
            }

            return response()->download($tmpPath, 'lecture-' . $lecture->id . '-qr.png')
                ->deleteFileAfterSend(true);
        } catch (BadMethodCallException | BaconRuntimeException $e) {
            if (file_exists($tmpPath)) {
                @unlink($tmpPath);
            }

            $svg = QrCode::size(400)->generate($signedUrl);

            return response($svg)
                ->header('Content-Type', 'image/svg+xml')
                ->header('Content-Disposition', 'attachment; filename="lecture-' . $lecture->id . '-qr.svg"');
        }
    }

    protected function authorizeLecture(Lecture $lecture): void
    {
        abort_if($lecture->lecturer_id !== Auth::id(), 403);
    }

    protected function generateSignedAttendanceUrl(Lecture $lecture): string
    {
        $expiryMinutes = (int) config('app.qr_signature_expire_minutes', 15);
        $expires = now()->addMinutes($expiryMinutes)->timestamp;
        $lectureId = (string) $lecture->id;
        $token = hash_hmac('sha256', $lectureId . '|' . $expires, (string) config('app.key'));

        return route('attendance.confirm', absolute: false)
            . '?lecture=' . urlencode($lectureId)
            . '&expires=' . urlencode((string) $expires)
            . '&token=' . urlencode($token);
    }
}
