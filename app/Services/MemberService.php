<?php

namespace App\Services;

use App\Models\Member;
use Illuminate\Database\Eloquent\Collection;

class MemberService
{
    public function createMember(array $data): Member
    {
        return Member::create([
            'name' => $data['name'],
            'join_date' => $data['join_date'],
            'status' => $data['status'] ?? 'active',
        ]);
    }

    public function updateMember(Member $member, array $data): Member
    {
        $member->update($data);
        return $member;
    }

    public function deactivateMember(Member $member): Member
    {
        return $this->updateMember($member, ['status' => 'inactive']);
    }

    public function activateMember(Member $member): Member
    {
        return $this->updateMember($member, ['status' => 'active']);
    }

    public function getAllActiveMembers(): Collection
    {
        return Member::where('status', 'active')->get();
    }

    public function getAllMembers(): Collection
    {
        return Member::all();
    }

    public function getMemberStats(Member $member): array
    {
        return [
            'total_contribution' => $member->getTotalContribution(),
            'total_fines' => $member->getTotalFines(),
            'loans_taken' => $member->getTotalLoansIssued(),
            'interest_paid' => $member->getTotalInterestPaid(),
            'outstanding_balance' => $member->getOutstandingBalance(),
            'active_loans_count' => $member->loans()->where('status', 'active')->count(),
        ];
    }

    public function getMemberReport(Member $member): array
    {
        return [
            'member' => $member,
            'stats' => $this->getMemberStats($member),
            'loans' => $member->loans,
            'recent_transactions' => $member->transactions()->latest()->take(10)->get(),
        ];
    }
}
