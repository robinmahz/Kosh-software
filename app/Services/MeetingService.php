<?php

namespace App\Services;

use App\Models\Meeting;
use App\Models\Member;
use App\Models\Attendance;
use App\Models\GroupFund;
use Carbon\Carbon;

class MeetingService
{
    private MemberService $memberService;
    private TransactionService $transactionService;
    private GroupFundService $groupFundService;

    public function __construct(
        MemberService $memberService,
        TransactionService $transactionService,
        GroupFundService $groupFundService
    ) {
        $this->memberService = $memberService;
        $this->transactionService = $transactionService;
        $this->groupFundService = $groupFundService;
    }

    const CONTRIBUTION_AMOUNT = 150;
    const ABSENT_FINE_AMOUNT = 20;

    public function createMeeting(Carbon $meetingDate): Meeting
    {
        return Meeting::create([
            'meeting_date' => $meetingDate,
            'total_contributions' => 0,
            'total_fines' => 0,
        ]);
    }

    public function recordAttendance(Meeting $meeting, Member $member, bool $present): Attendance
    {
        return Attendance::updateOrCreate(
            ['meeting_id' => $meeting->id, 'member_id' => $member->id],
            ['present' => $present]
        );
    }

    public function processContributions(Meeting $meeting): void
    {
        $this->recordAttendanceForAllMembers($meeting);

        $totalContributions = 0;
        $totalFines = 0;

        $attendances = $meeting->attendances()->with('member')->get();

        foreach ($attendances as $attendance) {
            // All members pay contribution
            $this->transactionService->recordTransaction(
                $attendance->member,
                'contribution',
                self::CONTRIBUTION_AMOUNT,
                "Contribution for meeting on {$meeting->meeting_date}",
                $meeting->meeting_date
            );
            $totalContributions += self::CONTRIBUTION_AMOUNT;

            // Absent members pay fine
            if (!$attendance->present) {
                $this->transactionService->recordTransaction(
                    $attendance->member,
                    'absent_fine',
                    self::ABSENT_FINE_AMOUNT,
                    "Absence fine for meeting on {$meeting->meeting_date}",
                    $meeting->meeting_date
                );
                $totalFines += self::ABSENT_FINE_AMOUNT;
            }
        }

        // Update group fund
        $totalAmount = $totalContributions + $totalFines;
        $this->groupFundService->addFunds($totalAmount);

        // Update meeting record
        $meeting->update([
            'total_contributions' => $totalContributions,
            'total_fines' => $totalFines,
        ]);
    }

    private function recordAttendanceForAllMembers(Meeting $meeting): void
    {
        $members = $this->memberService->getAllActiveMembers();

        foreach ($members as $member) {
            // Check if attendance already recorded, if not default to absent
            if (!$meeting->attendances()->where('member_id', $member->id)->exists()) {
                $this->recordAttendance($meeting, $member, false);
            }
        }
    }

    public function getMeetingStats(Meeting $meeting): array
    {
        $attendances = $meeting->attendances;
        $presentCount = $attendances->where('present', true)->count();
        $absentCount = $attendances->where('present', false)->count();

        return [
            'meeting_date' => $meeting->meeting_date,
            'total_members' => $attendances->count(),
            'present_count' => $presentCount,
            'absent_count' => $absentCount,
            'total_contributions' => $meeting->total_contributions,
            'total_fines' => $meeting->total_fines,
            'total_collected' => $meeting->total_contributions + $meeting->total_fines,
        ];
    }

    public function getUpcomingMeetings(int $days = 30)
    {
        $from = now();
        $to = now()->addDays($days);

        return Meeting::whereBetween('meeting_date', [$from, $to])
            ->orderBy('meeting_date')
            ->get();
    }

    public function getPastMeetings(int $limit = 12)
    {
        return Meeting::where('meeting_date', '<', now())
            ->orderByDesc('meeting_date')
            ->take($limit)
            ->get();
    }
}
