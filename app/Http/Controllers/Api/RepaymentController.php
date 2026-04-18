<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Repayment;
use App\Services\RepaymentService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RepaymentController extends Controller
{
    private RepaymentService $repaymentService;

    public function __construct(RepaymentService $repaymentService)
    {
        $this->repaymentService = $repaymentService;
    }

    /**
     * Display all repayments.
     */
    public function index(): JsonResponse
    {
        try {
            $repayments = Repayment::with('loan.member')->latest('repayment_date')->get();

            return response()->json([
                'success' => true,
                'data' => $repayments,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Process a repayment for a loan.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'loan_id' => 'required|exists:loans,id',
                'amount' => 'required|numeric|min:0.01',
                'repayment_date' => 'nullable|date',
            ]);

            $loan = Loan::findOrFail($validated['loan_id']);
            $repaymentDate = $validated['repayment_date'] ? Carbon::parse($validated['repayment_date']) : null;

            $repayment = $this->repaymentService->processRepayment(
                $loan,
                $validated['amount'],
                $repaymentDate
            );

            $repaymentStatus = $this->repaymentService->getRepaymentStatus($loan);

            return response()->json([
                'success' => true,
                'message' => 'Repayment processed successfully',
                'data' => [
                    'repayment' => $repayment->load('loan.member'),
                    'loan_status' => $repaymentStatus,
                    'loan_closed' => $loan->status === 'closed',
                ],
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Display a specific repayment.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $repayment = Repayment::with('loan.member')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $repayment,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Cannot update repayments - they are immutable once created.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Repayments cannot be updated once created',
        ], 422);
    }

    /**
     * Cannot delete repayments - they are immutable once created.
     */
    public function destroy(string $id): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Repayments cannot be deleted once created',
        ], 422);
    }

    /**
     * Get repayment history for a loan.
     */
    public function loanRepayments(string $loanId): JsonResponse
    {
        try {
            $loan = Loan::findOrFail($loanId);
            $repayments = $this->repaymentService->getLoanRepaymentHistory($loan);
            $status = $this->repaymentService->getRepaymentStatus($loan);

            return response()->json([
                'success' => true,
                'data' => [
                    'repayments' => $repayments,
                    'status' => $status,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Get group-wide repayment statistics.
     */
    public function groupStats(): JsonResponse
    {
        try {
            $stats = $this->repaymentService->getGroupRepaymentStats();

            return response()->json([
                'success' => true,
                'data' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
