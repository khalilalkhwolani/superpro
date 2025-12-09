<?php

namespace App\Domains\Accounting\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Accounting\Services\JournalEntryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JournalEntryController extends Controller
{
    protected $journalEntryService;

    public function __construct(JournalEntryService $journalEntryService)
    {
        $this->journalEntryService = $journalEntryService;
    }

    /**
     * Display a listing of journal entries
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $entries = $this->journalEntryService->getJournalEntries();
        return response()->json($entries);
    }

    /**
     * Display the specified journal entry
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $entry = $this->journalEntryService->getJournalEntry($id);
            return response()->json($entry);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Journal entry not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Store a new journal entry
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'entry_date' => 'required|date',
            'description' => 'required|string|max:255',
            'currency_id' => 'nullable|exists:currencies,id',
            'exchange_rate' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:draft,posted,cancelled',
            'source_type' => 'nullable|string|max:50',
            'source_id' => 'nullable|integer',
            'lines' => 'required|array|min:1',
            'lines.*.account_id' => 'required|exists:chart_of_accounts,id',
            'lines.*.description' => 'nullable|string|max:255',
            'lines.*.debit_amount' => 'nullable|numeric|min:0',
            'lines.*.credit_amount' => 'nullable|numeric|min:0',
            'lines.*.branch_id' => 'nullable|exists:branches,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $journalEntry = $this->journalEntryService->createJournalEntry($request->all());

            return response()->json($journalEntry, 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create journal entry',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Update the specified journal entry
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'entry_date' => 'required|date',
            'description' => 'required|string|max:255',
            'currency_id' => 'nullable|exists:currencies,id',
            'exchange_rate' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:draft,posted,cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $journalEntry = $this->journalEntryService->updateJournalEntry($id, $request->all());
            return response()->json($journalEntry);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update journal entry',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Remove the specified journal entry
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $this->journalEntryService->deleteJournalEntry($id);
            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete journal entry',
                'error' => $e->getMessage()
            ], 400);
        }
    }
}