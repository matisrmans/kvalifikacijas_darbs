<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class JobApplicationController extends Controller
{
    public function index(): Response
    {
        $applications = JobApplication::query()
            ->latest()
            ->paginate(15)
            ->through(fn (JobApplication $application): array => [
                'id' => $application->id,
                'name' => $application->name,
                'email' => $application->email,
                'cv_original_name' => $application->cv_original_name,
                'created_at' => $application->created_at->format('d M Y'),
            ]);
        return Inertia::render('admin/applications/index', [
            'applications' => $applications,
        ]);
    }
}