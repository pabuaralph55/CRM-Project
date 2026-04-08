<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Deal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DealController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(Deal::where('owner_id', $request->user()->id)
            ->with(['company', 'contact'])
            ->latest()
            ->paginate(10));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'stage' => ['required', 'in:lead,qualified,proposal,negotiation,won,lost'],
            'close_date' => ['nullable', 'date'],
            'company_id' => ['required', 'exists:companies,id'],
            'contact_id' => ['nullable', 'exists:contacts,id'],
        ]);

        $deal = Deal::create([...$validated, 'owner_id' => $request->user()->id]);

        return response()->json($deal->load(['company', 'contact']), 201);
    }

    public function show(Request $request, Deal $deal): JsonResponse
    {
        abort_unless($deal->owner_id === $request->user()->id, 403);
        return response()->json($deal->load(['company', 'contact', 'tasks']));
    }

    public function update(Request $request, Deal $deal): JsonResponse
    {
        abort_unless($deal->owner_id === $request->user()->id, 403);
        $deal->update($request->only(['name', 'amount', 'stage', 'close_date', 'company_id', 'contact_id']));
        return response()->json($deal->load(['company', 'contact']));
    }

    public function destroy(Request $request, Deal $deal): JsonResponse
    {
        abort_unless($deal->owner_id === $request->user()->id, 403);
        $deal->delete();
        return response()->json(status: 204);
    }
}
