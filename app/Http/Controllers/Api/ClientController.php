<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ClientController extends Controller
{
    /**
     * Display a listing of clients
     */
    public function index(Request $request): JsonResponse
    {
        $query = Client::query();

        // Apply filters
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
            });
        }

        $clients = $query->withCount('interactions')
                        ->orderBy('created_at', 'desc')
                        ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $clients->items(),
            'pagination' => [
                'current_page' => $clients->currentPage(),
                'last_page' => $clients->lastPage(),
                'per_page' => $clients->perPage(),
                'total' => $clients->total(),
            ]
        ]);
    }

    /**
     * Store a newly created client
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:clients,email',
                'phone' => 'required|string|max:20',
                'type' => 'required|string|in:individual,company',
                'company' => 'nullable|string|max:255',
                'address' => 'nullable|string|max:500',
                'city' => 'nullable|string|max:100',
                'postal_code' => 'nullable|string|max:20',
                'country' => 'nullable|string|max:100',
                'tax_number' => 'nullable|string|max:50',
                'status' => 'required|string|in:active,inactive,suspended',
                'credit_limit' => 'nullable|numeric|min:0',
                'payment_terms' => 'nullable|integer|min:0|max:365',
                'preferred_contact' => 'nullable|string|in:email,phone,sms',
                'notes' => 'nullable|string|max:1000',
            ]);

            $client = Client::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Client created successfully',
                'data' => $client
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Display the specified client
     */
    public function show(Client $client): JsonResponse
    {
        $client->load(['interactions' => function ($query) {
            $query->latest()->take(10);
        }]);

        return response()->json([
            'success' => true,
            'data' => $client
        ]);
    }

    /**
     * Update the specified client
     */
    public function update(Request $request, Client $client): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:clients,email,' . $client->id,
                'phone' => 'required|string|max:20',
                'type' => 'required|string|in:individual,company',
                'company' => 'nullable|string|max:255',
                'address' => 'nullable|string|max:500',
                'city' => 'nullable|string|max:100',
                'postal_code' => 'nullable|string|max:20',
                'country' => 'nullable|string|max:100',
                'tax_number' => 'nullable|string|max:50',
                'status' => 'required|string|in:active,inactive,suspended',
                'credit_limit' => 'nullable|numeric|min:0',
                'payment_terms' => 'nullable|integer|min:0|max:365',
                'preferred_contact' => 'nullable|string|in:email,phone,sms',
                'notes' => 'nullable|string|max:1000',
            ]);

            $client->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Client updated successfully',
                'data' => $client->fresh()
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Remove the specified client
     */
    public function destroy(Client $client): JsonResponse
    {
        // Check if client has any active voyages
        $activeVoyages = $client->voyages()->whereNotIn('status', ['complet', 'cancelled'])->count();
        
        if ($activeVoyages > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete client with active voyages'
            ], 422);
        }

        $client->delete();

        return response()->json([
            'success' => true,
            'message' => 'Client deleted successfully'
        ]);
    }

    /**
     * Get active clients for selection
     */
    public function active(): JsonResponse
    {
        $clients = Client::where('status', 'active')
                        ->orderBy('name')
                        ->get(['id', 'name', 'email', 'phone', 'type', 'company']);

        return response()->json([
            'success' => true,
            'data' => $clients
        ]);
    }

    /**
     * Get client statistics
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total' => Client::count(),
            'active' => Client::where('status', 'active')->count(),
            'inactive' => Client::where('status', 'inactive')->count(),
            'suspended' => Client::where('status', 'suspended')->count(),
            'by_type' => Client::selectRaw('type, COUNT(*) as count')
                              ->groupBy('type')
                              ->pluck('count', 'type'),
            'new_this_month' => Client::whereMonth('created_at', now()->month)
                                     ->whereYear('created_at', now()->year)
                                     ->count(),
            'with_credit_limit' => Client::whereNotNull('credit_limit')
                                        ->where('credit_limit', '>', 0)
                                        ->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Add interaction with client
     */
    public function addInteraction(Request $request, Client $client): JsonResponse
    {
        try {
            $validated = $request->validate([
                'type' => 'required|string|in:call,email,meeting,note',
                'subject' => 'required|string|max:255',
                'description' => 'required|string|max:1000',
                'date' => 'required|date',
            ]);

            $interaction = $client->interactions()->create(array_merge($validated, [
                'user_id' => auth()->id(),
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Interaction added successfully',
                'data' => $interaction
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }
}
