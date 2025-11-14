<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CashierSessionService;
use App\Models\CashSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CashierSessionController extends Controller
{
    protected $cashierSessionService;

    public function __construct(CashierSessionService $cashierSessionService)
    {
        $this->cashierSessionService = $cashierSessionService;
    }

    public function openSession(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'opening_balance' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = Auth::user();

        $session = $this->cashierSessionService->openSession($user->id, $request->opening_balance);

        return response()->json($session, 201);
    }

    public function closeSession(Request $request, CashSession $cashSession)
    {
        $validator = Validator::make($request->all(), [
            'closing_balance' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $result = $this->cashierSessionService->closeSession($cashSession->id, $request->closing_balance);

        return response()->json([
            'message' => 'Session closed successfully',
            'variance_report' => $result,
        ], 200);
    }
}