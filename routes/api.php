<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\MeetingController;
use App\Http\Controllers\Api\LoanController;
use App\Http\Controllers\Api\RepaymentController;
use App\Http\Controllers\Api\ReportController;

Route::prefix('api')->group(function () {
    // Member routes
    Route::apiResource('members', MemberController::class);
    Route::get('members/{id}/stats', [MemberController::class, 'stats']);
    Route::get('active-members', [MemberController::class, 'active']);

    // Meeting routes
    Route::apiResource('meetings', MeetingController::class);
    Route::post('meetings/{id}/attendance', [MeetingController::class, 'recordAttendance']);
    Route::post('meetings/{id}/process-contributions', [MeetingController::class, 'processContributions']);
    Route::get('upcoming-meetings', [MeetingController::class, 'upcoming']);

    // Loan routes
    Route::apiResource('loans', LoanController::class);
    Route::get('members/{memberId}/loans', [LoanController::class, 'memberLoans']);
    Route::get('members/{memberId}/active-loans', [LoanController::class, 'memberActiveLoans']);
    Route::get('loans-report', [LoanController::class, 'groupReport']);
    Route::post('loans/update-interest', [LoanController::class, 'updateAllInterest']);

    // Repayment routes
    Route::apiResource('repayments', RepaymentController::class);
    Route::get('loans/{loanId}/repayments', [RepaymentController::class, 'loanRepayments']);
    Route::get('repayments-stats', [RepaymentController::class, 'groupStats']);

    // Report routes
    Route::get('reports/dashboard', [ReportController::class, 'dashboard']);
    Route::get('reports/group-summary', [ReportController::class, 'groupSummary']);
    Route::get('reports/monthly', [ReportController::class, 'monthlyReport']);
    Route::get('reports/member-wise', [ReportController::class, 'memberWiseReport']);
    Route::get('reports/members/{memberId}', [ReportController::class, 'memberReport']);
    Route::get('reports/transactions', [ReportController::class, 'allTransactions']);
    Route::get('reports/transactions-by-type', [ReportController::class, 'transactionsByType']);

    // Group Fund routes
    Route::get('group-fund/balance', function () {
        $groupFund = \App\Models\GroupFund::getInstance();
        return response()->json([
            'success' => true,
            'balance' => $groupFund->getBalance(),
            'formatted' => 'Rs. ' . number_format($groupFund->getBalance(), 2),
        ]);
    });
});

Route::get('/api', function () {
    return response()->json([
        'status' => 'Kosh Finance Management System API',
        'version' => '1.0',
        'endpoints' => [
            'members' => '/api/members',
            'meetings' => '/api/meetings',
            'loans' => '/api/loans',
            'repayments' => '/api/repayments',
            'reports' => '/api/reports/*',
        ],
    ]);
});
