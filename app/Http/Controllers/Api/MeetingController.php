<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use App\Models\Member;
use App\Services\MeetingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MeetingController extends Controller
{
    private MeetingService $meetingService;

    public function __construct(MeetingService $meetingService)
    {
        $this->meetingService = $meetingService;
    }

    /**
     * Display a listing of past meetings.
     */
    public function index(): JsonResponse
    {
        try {
            $meetings = $this->meetingService->getPastMeetings(50);

            return response()->json([
                'success' => true,
                'message' => 'Meetings retrieved successfully',
                'data' => $meetings,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new meeting.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'meeting_date' => 'required|date',
            ]);

            $meeting = $this->meetingService->createMeeting(
                Carbon::parse($validated['meeting_date'])
            );

            return response()->json([
                'success' => true,
                'message' => 'Meeting created successfully',
                'data' => $meeting,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Display the specified meeting.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $meeting = Meeting::with('attendances.member')->findOrFail($id);
            $stats = $this->meetingService->getMeetingStats($meeting);

            return response()->json([
                'success' => true,
                'data' => [
                    'meeting' => $meeting,
                    'stats' => $stats,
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
     * Record attendance for a meeting.
     */
    public function recordAttendance(Request $request, string $id): JsonResponse
    {
        try {
            $meeting = Meeting::findOrFail($id);
            $validated = $request->validate([
                'attendances' => 'required|array',
                'attendances.*.member_id' => 'required|exists:members,id',
                'attendances.*.present' => 'required|boolean',
            ]);

            foreach ($validated['attendances'] as $attendance) {
                $member = Member::findOrFail($attendance['member_id']);
                $this->meetingService->recordAttendance(
                    $meeting,
                    $member,
                    $attendance['present']
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Attendance recorded successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Process contributions and fines for a meeting.
     */
    public function processContributions(string $id): JsonResponse
    {
        try {
            $meeting = Meeting::findOrFail($id);

            if ($meeting->total_contributions > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Contributions already processed for this meeting',
                ], 422);
            }

            $this->meetingService->processContributions($meeting);

            $stats = $this->meetingService->getMeetingStats($meeting);

            return response()->json([
                'success' => true,
                'message' => 'Contributions processed successfully',
                'data' => [
                    'meeting' => $meeting,
                    'stats' => $stats,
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
     * Remove a meeting.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $meeting = Meeting::findOrFail($id);
            $meeting->delete();

            return response()->json([
                'success' => true,
                'message' => 'Meeting deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Get upcoming meetings.
     */
    public function upcoming(): JsonResponse
    {
        try {
            $meetings = $this->meetingService->getUpcomingMeetings(30);

            return response()->json([
                'success' => true,
                'data' => $meetings,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
