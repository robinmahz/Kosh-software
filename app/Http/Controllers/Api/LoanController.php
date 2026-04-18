<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Member;
use App\Services\LoanService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LoanController extends Controller
{
    private LoanService $loanService;

    public function __construct(LoanService $loanService)
    {
        $this->loanService = $loanService;
    }

    /**
     * Display all loans.
     */
    public function index(): JsonResponse
    {
        try {
            // Update all interest before returning
            $this->loanService->updateAllLoansInterest();

            $loans = Loan::with('member', 'repayments')->get();

            return response()->json([
                'success' => true,
                'data' => $loans,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Issue a new loan.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'member_id' => 'required|exists:members,id',
                'principal' => 'required|numeric|min:0.01',
                'rate_per_month' => 'required|numeric|min:0|max:100',
                'loan_date' => 'nullable|date',
            ]);

            $member = Member::findOrFail($validated['member_id']);
            $loanDate = $validated['loan_date'] ? Carbon::parse($validated['loan_date']) : null;

            $loan = $this->loanService->issueLoan(
                $member,
                $validated['principal'],
                $validated['rate_per_month'],
                $loanDate
            );

            return response()->json([
                'success' => true,
                'message' => 'Loan issued successfully',
                'data' => $loan->load('member', 'repayments'),
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Display a specific loan.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $loan = Loan::with('member', 'repayments')->findOrFail($id);

            // Recalculate interest before returning
            $this->loanService->updateAccumulatedInterest($loan);
            $loan->refresh();

            $details = $this->loanService->getLoanDetails($loan);

            return response()->json([
                'success' => true,
                'data' => array_merge($loan->toArray(), $details),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Update loan record.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $loan = Loan::findOrFail($id);

            // Update is limited - only rate can be updated for active loans, or status can be updated
            $validated = $request->validate([
                'status' => 'in:active,closed',
            ]);

            $loan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Loan updated successfully',
                'data' => $loan,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Remove a loan (only if active and not yet disbursed).
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $loan = Loan::findOrFail($id);

            if ($loan->status === 'closed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete a closed loan',
                ], 422);
            }

            $loan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Loan deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Get all loans for a specific member.
     */
    public function memberLoans(string $memberId): JsonResponse
    {
        try {
            $member = Member::findOrFail($memberId);

            // Update interest for all member loans
            $loans = $this->loanService->getMemberLoans($member, null);
            foreach ($loans as $loan) {
                $this->loanService->updateAccumulatedInterest($loan);
            }

            $loans = $this->loanService->getMemberLoans($member, null);

            return response()->json([
                'success' => true,
                'data' => $loans->load('repayments'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Get all active loans for a specific member.
     */
    public function memberActiveLoans(string $memberId): JsonResponse
    {
        try {
            $member = Member::findOrFail($memberId);

            // Update interest for member's active loans
            $loans = $this->loanService->getActiveLoansByMember($member);
            foreach ($loans as $loan) {
                $this->loanService->updateAccumulatedInterest($loan);
            }

            $loans = $this->loanService->getActiveLoansByMember($member);

            return response()->json([
                'success' => true,
                'data' => $loans->load('repayments'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Get group-wide loan report.
     */
    public function groupReport(): JsonResponse
    {
        try {
            $report = $this->loanService->getGroupLoansReport();

            return response()->json([
                'success' => true,
                'data' => $report,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update accumulated interest on all loans.
     */
    public function updateAllInterest(): JsonResponse
    {
        try {
            $this->loanService->updateAllLoansInterest();

            return response()->json([
                'success' => true,
                'message' => 'Interest updated for all loans',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
