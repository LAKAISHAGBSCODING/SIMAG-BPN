<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class StatusController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $registration = $user->registration;
        $registration = $registration?->isSubmitted() ? $registration : null;

        $demo = config('simag.contoh') && $registration?->status === 'diperiksa';
        $isExample = $demo && $request->query('contoh') === 'wawancara';

        if ($isExample) {
            $registration = $this->example($registration);
        }

        return view('status', [
            'user' => $user,
            'registration' => $registration,
            'fileCount' => $registration ? $user->registration->documents()->count() : 0,
            'demo' => $demo,
            'isExample' => $isExample,
        ]);
    }

    /** Peserta menjawab jadwal wawancara: hadir atau minta jadwal lain. */
    public function respond(Request $request)
    {
        $data = $request->validate([
            'jawaban' => ['required', Rule::in(['hadir', 'jadwal_ulang'])],
        ]);

        $registration = $request->user()->registration;
        abort_unless($registration?->status === 'wawancara', 404);

        $registration->forceFill(['interview_response' => $data['jawaban']])->save();

        return to_route('status');
    }

    /** Contoh tampilan saja, tidak pernah disimpan. */
    private function example(Registration $registration): Registration
    {
        $copy = $registration->replicate();

        return $copy->forceFill([
            'status' => 'wawancara',
            'interview_at' => Carbon::now()->addWeekdays(3)->setTime(9, 0),
            'interview_place' => config('simag.kantor'),
            'interview_note' => 'bawa dokumen asli.',
        ]);
    }
}
