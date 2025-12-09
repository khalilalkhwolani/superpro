<?php

namespace App\Domains\Finance\Controllers;

use App\Domains\Finance\Models\CashSession;
use App\Domains\Finance\Services\CashierSessionService;
use App\Domains\Finance\Resources\CashSessionResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class CashierSessionController extends Controller
{
    protected $cashierSessionService;

    public function __construct(CashierSessionService $cashierSessionService)
    {
        $this->cashierSessionService = $cashierSessionService;
    }

    /**
     * Display a listing of cashier sessions.
     */
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('view-cashier-sessions');

        $query = CashSession::with(['cashRegister', 'user']);

        // Apply filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('cash_register_id')) {
            $query->where('cash_register_id', $request->cash_register_id);
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('date_from') && $request->has('date_to')) {
            $query->whereBetween('session_start', [$request->date_from, $request->date_to]);
        }

        $sessions = $query->latest()->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => CashSessionResource::collection($sessions),
            'meta' => [
                'total' => $sessions->total(),
                'per_page' => $sessions->perPage(),
                'current_page' => $sessions->currentPage(),
                'last_page' => $sessions->lastPage(),
            ]
        ]);
    }

    /**
     * Store a newly created cashier session.
     */
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create-cashier-session');

        $request->validate([
            'cash_register_id' => 'required|exists:cash_registers,id',
            'opening_balance' => 'required|numeric|min:0',
        ]);

        $session = $this->cashierSessionService->openSession(
            auth()->id(),
            $request->opening_balance
        );

        return response()->json([
            'message' => 'Cashier session opened successfully',
            'data' => new CashSessionResource($session)
        ], 201);
    }

    /**
     * Display the specified cashier session.
     */
    public function show(CashSession $cashSession): JsonResponse
    {
        Gate::authorize('view-cashier-session', $cashSession);

        return response()->json([
            'data' => new CashSessionResource($cashSession->load(['cashRegister', 'user', 'salesInvoices']))
        ]);
    }

    /**
     * Close the specified cashier session.
     */
    public function close(Request $request, CashSession $cashSession): JsonResponse
    {
        Gate::authorize('close-cashier-session', $cashSession);

        $request->validate([
            'closing_balance' => 'required|numeric|min:0',
        ]);

        $result = $this->cashierSessionService->closeSession(
            $cashSession->id,
            $request->closing_balance
        );

        return response()->json([
            'message' => 'Cashier session closed successfully',
            'data' => $result
        ]);
    }

    /**
     * Get current open session for authenticated user.
     */
    public function currentSession(): JsonResponse
    {
        $session = CashSession::where('user_id', auth()->id())
            ->where('status', 'open')
            ->with(['cashRegister'])
            ->first();

        if (!$session) {
            return response()->json([
                'message' => 'No open session found'
            ], 404);
        }

        return response()->json([
            'data' => new CashSessionResource($session)
        ]);
    }

    /**
     * Get session summary.
     */
    public function summary(CashSession $cashSession): JsonResponse
    {
        Gate::authorize('view-cashier-session', $cashSession);

        $summary = [
            'session_id' => $cashSession->id,
            'cash_register' => $cashSession->cashRegister->name,
            'user' => $cashSession->user->name,
            'opening_balance' => $cashSession->opening_balance,
            'closing_balance' => $cashSession->closing_balance,
            'system_calculated_cash' => $cashSession->system_calculated_cash,
            'difference' => $cashSession->difference,
            'status' => $cashSession->status,
            'session_start' => $cashSession->session_start,
            'session_end' => $cashSession->session_end,
            'sales_count' => $cashSession->salesInvoices()->count(),
            'sales_amount' => $cashSession->salesInvoices()->sum('total_amount'),
        ];

        return response()->json([
            'data' => $summary
        ]);
    }
}