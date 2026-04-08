<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(Contact::where('owner_id', $request->user()->id)->with('company')->latest()->paginate(10));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'title' => ['nullable', 'string', 'max:255'],
            'company_id' => ['required', 'exists:companies,id'],
        ]);

        $contact = Contact::create([...$validated, 'owner_id' => $request->user()->id]);

        return response()->json($contact->load('company'), 201);
    }

    public function show(Request $request, Contact $contact): JsonResponse
    {
        abort_unless($contact->owner_id === $request->user()->id, 403);
        return response()->json($contact->load('company'));
    }

    public function update(Request $request, Contact $contact): JsonResponse
    {
        abort_unless($contact->owner_id === $request->user()->id, 403);
        $contact->update($request->only(['first_name', 'last_name', 'email', 'phone', 'title', 'company_id']));
        return response()->json($contact->load('company'));
    }

    public function destroy(Request $request, Contact $contact): JsonResponse
    {
        abort_unless($contact->owner_id === $request->user()->id, 403);
        $contact->delete();
        return response()->json(status: 204);
    }
}
