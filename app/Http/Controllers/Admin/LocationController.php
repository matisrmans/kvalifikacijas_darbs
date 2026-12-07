<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class LocationController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/locations/index', [
            'locations' => Location::query()
                ->orderBy('name')
                ->get(['id', 'name', 'country', 'lat', 'lng', 'description']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/locations/form', [
            'location' => null,
        ]);
    }

    public function store(LocationRequest $request): RedirectResponse
    {
        Location::create($request->validated());

        return redirect()
            ->route('admin.locations.index')
            ->with('success', 'Location has been created successfully.');
    }

    public function edit(Location $location): Response
    {
        return Inertia::render('admin/locations/form', [
            'location' => $location->only([
                'id', 
                'name', 
                'country', 
                'lat', 
                'lng', 
                'description'
            ]),
        ]);
    }

    public function update(LocationRequest $request, Location $location): RedirectResponse
    {
        $location -> update($request->validated());

        return redirect()
            ->route('admin.locations.index')
            ->with('success', 'Location has been updated successfully.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        $location->delete();

        return redirect()
            ->route('admin.locations.index')
            ->with('success', 'Location has been deleted successfully.');
    }
}