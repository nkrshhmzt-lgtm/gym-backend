<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CheckInController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CheckIn::with('member.activeMembership')
            ->orderBy('check_in_time', 'desc');

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('member', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('member_id', 'like', "%{$search}%");
            });
        }

        // Filter by date
        if ($request->has('date')) {
            $query->whereDate('check_in_time', $request->date);
        }

        $checkIns = $query->paginate($request->get('per_page', 15));

        return response()->json($checkIns);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'member_id_input' => 'sometimes|string', // For QR code or member_id input
        ]);

        // If member_id_input is provided, find member by member_id or qr_code
        if ($request->has('member_id_input')) {
            $member = Member::where('member_id', $request->member_id_input)
                ->orWhere('qr_code', $request->member_id_input)
                ->first();

            if (!$member) {
                return response()->json([
                    'message' => 'Member not found',
                    'status' => 'failed',
                ], 404);
            }
        } else {
            $member = Member::findOrFail($request->member_id);
        }

        // Check membership status
        $activeMembership = $member->activeMembership;
        $status = 'success';

        if (!$activeMembership || $activeMembership->end_date < now()) {
            $status = 'expired';
        }

        // Create check-in
        $checkIn = CheckIn::create([
            'member_id' => $member->id,
            'check_in_time' => now(),
            'status' => $status,
        ]);

        return response()->json([
            'message' => $status === 'success' ? 'Check-in successful' : 'Membership expired',
            'check_in' => $checkIn->load('member.activeMembership'),
            'status' => $status,
        ], $status === 'success' ? 201 : 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $checkIn = CheckIn::with('member.activeMembership')->findOrFail($id);

        return response()->json($checkIn);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $checkIn = CheckIn::findOrFail($id);
        $checkIn->delete();

        return response()->json([
            'message' => 'Check-in deleted successfully',
        ]);
    }

    /**
     * Get today's check-ins statistics
     */
    public function todayStats()
    {
        $today = now()->startOfDay();

        $totalCheckIns = CheckIn::whereDate('check_in_time', $today)->count();
        $expiredAttempts = CheckIn::whereDate('check_in_time', $today)
            ->where('status', 'expired')
            ->count();

        return response()->json([
            'total_check_ins_today' => $totalCheckIns,
            'expired_subscription_attempts' => $expiredAttempts,
        ]);
    }

    /**
     * Get recent check-ins
     */
    public function recent()
    {
        $checkIns = CheckIn::with('member.activeMembership')
            ->orderBy('check_in_time', 'desc')
            ->limit(10)
            ->get();

        return response()->json($checkIns);
    }
}
