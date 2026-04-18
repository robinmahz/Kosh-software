<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Services\MemberService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MemberController extends Controller
{
    private MemberService $memberService;

    public function __construct(MemberService $memberService)
    {
        $this->memberService = $memberService;
    }

    /**
     * Display a listing of all members.
     */
    public function index(): JsonResponse
    {
        try {
            $members = $this->memberService->getAllMembers();
            return response()->json([
                'success' => true,
                'message' => 'Members retrieved successfully',
                'data' => $members,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created member.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'join_date' => 'required|date',
                'status' => 'in:active,inactive',
            ]);

            $member = $this->memberService->createMember($validated);

            return response()->json([
                'success' => true,
                'message' => 'Member created successfully',
                'data' => $member,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Display the specified member with stats.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $member = Member::findOrFail($id);
            $report = $this->memberService->getMemberReport($member);

            return response()->json([
                'success' => true,
                'message' => 'Member details retrieved successfully',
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
     * Update the specified member.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $member = Member::findOrFail($id);
            $validated = $request->validate([
                'name' => 'string|max:255',
                'status' => 'in:active,inactive',
            ]);

            $updated = $this->memberService->updateMember($member, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Member updated successfully',
                'data' => $updated,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Remove the specified member.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $member = Member::findOrFail($id);
            $this->memberService->deactivateMember($member);

            return response()->json([
                'success' => true,
                'message' => 'Member deactivated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Get all active members.
     */
    public function active(): JsonResponse
    {
        try {
            $members = $this->memberService->getAllActiveMembers();
            return response()->json([
                'success' => true,
                'data' => $members,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get member statistics.
     */
    public function stats(string $id): JsonResponse
    {
        try {
            $member = Member::findOrFail($id);
            $stats = $this->memberService->getMemberStats($member);

            return response()->json([
                'success' => true,
                'data' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}
