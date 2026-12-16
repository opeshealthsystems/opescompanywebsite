<?php

namespace App\Http\Controllers;

use App\Models\InternshipApplication;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Public intake for the Digital Health & Medical Informatics internship. */
class InternshipController extends Controller
{
    public function show()
    {
        return view('pages.internship');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'full_name'            => 'required|string|max:120',
            'email'                => 'required|email|max:150',
            'phone'                => 'required|string|max:30',
            'city'                 => 'nullable|string|max:80',
            'country'              => 'nullable|string|max:60',
            'profession'           => ['required', Rule::in(array_keys(InternshipApplication::$professions))],
            'stage'                => ['required', Rule::in(array_keys(InternshipApplication::$stages))],
            'institution'          => 'nullable|string|max:160',
            'licence_number'       => 'nullable|string|max:80',
            'preferred_start_date' => 'nullable|date|after_or_equal:today',
            'motivation'           => 'required|string|max:2000',
            'cv'                   => 'required|file|mimes:pdf,doc,docx|max:5120',
            'consent'              => 'accepted',
        ]);

        unset($validated['cv']);

        $application = InternshipApplication::create(array_merge($validated, [
            'cv_path'    => $request->file('cv')->store('internships/'.now()->format('Y/m'), 'local'),
            'consent'    => true,
            'locale'     => app()->getLocale(),
            'status'     => 'new',
            'ip_address' => $request->ip(),
        ]));

        $admins = User::role(['admin', 'super_admin'])->get();

        if ($admins->isNotEmpty()) {
            Notification::make()
                ->title('New internship application: '.$application->full_name)
                ->body(InternshipApplication::$professions[$application->profession]['en'].' · '.$application->email)
                ->icon('heroicon-o-academic-cap')
                ->iconColor('info')
                ->sendToDatabase($admins);
        }

        return redirect()
            ->route('internship', ['locale' => app()->getLocale()])
            ->with('success', true);
    }
}
