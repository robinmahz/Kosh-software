<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Services\MemberService;
use App\Services\TransactionService;
use App\Services\LoanService;
use App\Services\RepaymentService;
use App\Services\GroupFundService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    private MemberService $memberService;
    private TransactionService $transactionService;
    private LoanService $loanService;
    private RepaymentService $repaymentService;
    private GroupFundService $groupFundService;

    public function __construct(
        MemberService $memberService,
        TransactionService $transactionService,
        LoanService $loanService,
        RepaymentService $repaymentService,
        GroupFundService $groupFundService
    ) {
        $this->memberService = $memberService;
        $this->transactionService = $transactionService;
        $this->loanService = $loanService;
        $this->repaymentService = $repaymentService;
        $this->groupFundService = $groupFundService;
    }

    /**
     * Get comprehensive group report.
     */
    public function groupSummary(): JsonResponse
    {
        try {
            $groupFundBalance = $this->groupFundService->getBalance();
            $loanReport = $this->loanService->getGroupLoansReport();
            $repaymentStats = $this->repaymentService->getGroupRepaymentStats();
            $memberCount = Member::where('status', 'active')->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'group_fund_balance' => $groupFundBalance,
                    'formatted_balance' => 'Rs. ' . number_format($groupFundBalance, 2),
                    'member_count' => $memberCount,
                    'loan_statistics' => $loanReport,
                    'repayment_statistics' => $repaymentStats,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get monthly report for a specific month and year.
     */
    public function monthlyReport(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'year' => 'required|integer|min:2020',
                'month' => 'required|integer|min:1|max:12',
            ]);

            $monthlyData = $this->transactionService->getMonthlyReport(
                $validated['year'],
                $validated['month']
            );

            $monthName = \DateTime::createFromFormat('!m', $validated['month'])->format('F');

            return response()->json([
                'success' => true,
                'data' => [
                    'month' => $monthName,
                    'year' => $validated['year'],
                    'transactions' => $monthlyData,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get member-wise report.
     */
    public function memberWiseReport(): JsonResponse
    {
        try {
            $members = $this->memberService->getAllMembers();
            $report = $members->map(function ($member) {
                return [
                    'member_id' => $member->id,
                    'name' => $member->name,
                    'status' => $member->status,
                    'stats' => $this->memberService->getMemberStats($member),
                ];
            });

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
     * Get detailed member report.
     */
    public function memberReport(string $memberId): JsonResponse
    {
        try {
            $member = Member::findOrFail($memberId);
            $report = $this->memberService->getMemberReport($member);

            return response()->json([
                'success' => true,
                'data' => $report,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Get all transactions report.
     */
    public function allTransactions(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'limit' => 'integer|min:1|max:500',
            ]);

            $limit = $validated['limit'] ?? 100;
            $transactions = $this->transactionService->getTransactionHistory($limit);

            return response()->json([
                'success' => true,
                'data' => $transactions->load('member'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get transactions by type.
     */
    public function transactionsByType(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'type' => 'required|in:contribution,absent_fine,loan_issued,interest_added,repayment',
            ]);

            $transactions = $this->transactionService
                ->getTransactionsByType($validated['type'])
                ->load('member');

            return response()->json([
                'success' => true,
                'data' => [
                    'type' => $validated['type'],
                    'count' => $transactions->count(),
                    'total' => $transactions->sum('amount'),
                    'transactions' => $transactions,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Dashboard summary for quick overview.
     */
    public function dashboard(): JsonResponse
    {
        try {
            $groupFund = $this->groupFundService->getBalance();
            $loanReport = $this->loanService->getGroupLoansReport();
            $memberCount = Member::where('status', 'active')->count();
            $totalMembers = Member::count();

            return response()->json([
                'success' => true,
                'data' => [
                    'group_balance' => $groupFund,
                    'formatted_balance' => 'Rs. ' . number_format($groupFund, 2),
                    'active_loans_count' => $loanReport['total_active_loans'],
                    'total_outstanding' => $loanReport['total_outstanding_amt'],
                    'active_members' => $memberCount,
                    'total_members' => $totalMembers,
                    'total_loans_issued' => $loanReport['total_loans_issued'],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
