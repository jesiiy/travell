<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Services\RecommendationService;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function manage()
    {
        $packages = Package::query()->orderByDesc('created_at')->paginate(12);
        return view('packages.index', compact('packages'));
    }

    public function create()
    {
        return view('packages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'destination' => ['required','string','max:255'],
            'price' => ['required','numeric','min:0'],
            'duration_days' => ['required','integer','min:1'],
            'rating' => ['nullable','numeric','min:0','max:5'],
            'tags' => ['nullable','string'],
            'description' => ['nullable','string'],
        ]);
        $data['tags'] = isset($data['tags']) && $data['tags'] !== ''
            ? array_values(array_filter(array_map('trim', explode(',', $data['tags']))))
            : null;
        Package::create($data);
        return redirect('/dashboard/packages')->with('status', 'Paket berhasil ditambahkan');
    }

    public function edit(Package $package)
    {
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'destination' => ['required','string','max:255'],
            'price' => ['required','numeric','min:0'],
            'duration_days' => ['required','integer','min:1'],
            'rating' => ['nullable','numeric','min:0','max:5'],
            'tags' => ['nullable','string'],
            'description' => ['nullable','string'],
        ]);
        $data['tags'] = isset($data['tags']) && $data['tags'] !== ''
            ? array_values(array_filter(array_map('trim', explode(',', $data['tags']))))
            : null;
        $package->update($data);
        return redirect('/dashboard/packages')->with('status', 'Paket berhasil diperbarui');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect('/dashboard/packages')->with('status', 'Paket berhasil dihapus');
    }
    public function index(Request $request)
    {
        $perPage = (int)($request->query('per_page', 10));
        $packages = Package::query()->orderByDesc('rating')->paginate($perPage);

        return response()->json($packages);
    }

    public function recommend(Request $request, RecommendationService $service)
    {
        $preferences = [
            'destination' => $request->query('destination'),
            'budget_min' => $request->query('budget_min') !== null ? (float)$request->query('budget_min') : null,
            'budget_max' => $request->query('budget_max') !== null ? (float)$request->query('budget_max') : null,
            'duration_days' => $request->query('duration_days') !== null ? (int)$request->query('duration_days') : null,
            'tags' => $request->query('tags') ? explode(',', (string)$request->query('tags')) : [],
        ];

        $limit = (int)$request->query('limit', 10);
        $result = $service->recommend($preferences, $limit);

        return response()->json($result);
    }
}
