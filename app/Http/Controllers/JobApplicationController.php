<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobApplicationRequest;
use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class JobApplicationController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('careers/apply');
    }

    public function store(StoreJobApplicationRequest $request): RedirectResponse
    {
        $file = $request->file('cv');
        $path = $file->store('cvs');
        
        JobApplication::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'cv_path' => $path,
            'cv_original_name' => $file->getClientOriginalName(),
            'motivation' => $request->input('motivation'),
        ]);

        return redirect()
            ->route('careers.apply')
            ->with('success', 'Your application has been submitted successfully.');
    }
}