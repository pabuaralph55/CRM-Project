<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json($request->user()->id
            ? Company::where('owner_id', $request->user()->id)->latest()->paginate(10)
            : []);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $company = Company::create([...$validated, 'owner_id' => $request->user()->id]);

        return response()->json($company, 201);
    }

    public function show(Request $request, Company $company): JsonResponse
    {
        abort_unless($company->owner_id === $request->user()->id, 403);
        return response()->json($company->load('contacts', 'deals'));
    }

    public function update(Request $request, Company $company): JsonResponse
    {
        abort_unless($company->owner_id === $request->user()->id, 403);
        $company->update($request->only(['name', 'industry', 'website', 'phone']));
        return response()->json($company);
    }

    public function destroy(Request $request, Company $company): JsonResponse
    {
        abort_unless($company->owner_id === $request->user()->id, 403);
        $company->delete();
        return response()->json(status: 204);
    }
}
