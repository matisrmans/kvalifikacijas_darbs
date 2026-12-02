<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\JobApplication;
use App\Models\User;
use App\Models\Locattion;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return inertia::render('Admin/Dashboard', [
            'stats' => [
                'applications' => JobApplication::query()->count(),
                'users' => User::query()->count(),
                'locations' => Locattion::query()->count(),
                'admins' => User::query()->where('is_admin', true)->count()
            ],
            'recentApplications' => JobApplication::query()
                ->latest()
                ->take(5)
                ->get(['id', 'name', 'email','created_at'])
                ->map(fn (JobApplication $application): array => [
                    'id' => $application->id,
                    'name' => $application->name,
                    'email' => $application->email,
                    'created_at' => $application->created_at->format('d M Y'),
                ]),
        ]);
    }
}