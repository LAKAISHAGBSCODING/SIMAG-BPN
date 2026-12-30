<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    /** Langkah 1: data diri. Nama dan asal kampus terisi dari akun. */
    public function create(Request $request)
    {
        $registration = $request->user()->registration;

        if ($registration?->isSubmitted()) {
            return to_route('status');
        }

        return view('pendaftaran.data-diri', [
            'user' => $request->user(),
            'registration' => $registration,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->registration?->isSubmitted()) {
            return to_route('status');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'institution' => ['required', 'string', 'max:150'],
            'major' => ['required', 'string', 'max:100'],
            'student_number' => ['required', 'string', 'max:30'],
            'phone' => ['required', 'regex:/^(\+62|62|0)8[0-9\s\-]{7,14}$/'],
            'type' => ['required', Rule::in(config('simag.jenis_magang'))],
            'start_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after:start_date'],
        ]);

        $user->registration()->updateOrCreate([], $data);

        return to_route('berkas');
    }

    /** Langkah 2: unggah berkas. */
    public function files(Request $request)
    {
        $registration = $request->user()->registration;

        return match (true) {
            $registration === null => to_route('pendaftaran'),
            $registration->isSubmitted() => to_route('status'),
            default => view('pendaftaran.berkas', ['user' => $request->user()]),
        };
    }

    public function submit(Request $request)
    {
        $registration = $request->user()->registration;

        if ($registration === null) {
            return to_route('pendaftaran');
        }

        if ($registration->isSubmitted()) {
            return to_route('status');
        }

        $kinds = array_keys(config('simag.berkas'));

        $request->validate(array_fill_keys($kinds, [
            'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:'.config('simag.maks_berkas_kb'),
        ]));

        DB::transaction(function () use ($request, $registration, $kinds) {
            foreach ($kinds as $kind) {
                $file = $request->file($kind);

                $registration->documents()->updateOrCreate(['kind' => $kind], [
                    'filename' => mb_substr($file->getClientOriginalName(), 0, 200),
                    'mime' => $file->getMimeType(),
                    'size' => $file->getSize(),
                    'content' => base64_encode($file->get()),
                ]);
            }

            $registration->forceFill(['status' => 'diperiksa', 'submitted_at' => now()])->save();
        });

        return to_route('berkas.terkirim');
    }

    public function sent(Request $request)
    {
        if (! $request->user()->registration?->isSubmitted()) {
            return to_route('pendaftaran');
        }

        return view('pendaftaran.terkirim', ['user' => $request->user()]);
    }
}
