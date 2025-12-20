<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Member::with(['activeMembership', 'memberships']);

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('member_id', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $status = $request->status;
            if ($status === 'active') {
                $query->whereHas('memberships', function($q) {
                    $q->where('status', 'active')
                      ->where('end_date', '>=', now());
                });
            } elseif ($status === 'expired') {
                $query->whereHas('memberships', function($q) {
                    $q->where('status', 'expired')
                      ->orWhere('end_date', '<', now());
                });
            } elseif ($status === 'near_expiry') {
                $query->whereHas('memberships', function($q) {
                    $q->where('status', 'active')
                      ->where('end_date', '>=', now())
                      ->where('end_date', '<=', now()->addDays(30));
                });
            }
        }

        $members = $query->paginate($request->get('per_page', 15));

        // Add membership status and days left to each member
        $members->getCollection()->transform(function($member) {
            $activeMembership = $member->activeMembership;
            if ($activeMembership) {
                $member->status = $activeMembership->end_date >= now() ? 'active' : 'expired';
                $member->days_left = $activeMembership->end_date >= now() 
                    ? now()->diffInDays($activeMembership->end_date) 
                    : 0;
                $member->plan_type = $activeMembership->plan_type;
                $member->end_date = $activeMembership->end_date;
            } else {
                $member->status = 'no_membership';
                $member->days_left = 0;
                $member->plan_type = null;
                $member->end_date = null;
            }
            return $member;
        });

        return response()->json($members);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:members,email',
            'phone' => 'required|string',
            'age' => 'nullable|integer|min:1|max:150',
            'weight' => 'nullable|numeric|min:0',
        ]);

        // Generate member_id
        $lastMember = Member::orderBy('id', 'desc')->first();
        $memberNumber = $lastMember ? (int) substr($lastMember->member_id, 1) + 1 : 1;
        $memberId = 'M' . str_pad($memberNumber, 3, '0', STR_PAD_LEFT);

        // Generate QR code
        $qrCode = 'QR-' . Str::random(10);

        $member = Member::create([
            'member_id' => $memberId,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'age' => $request->age,
            'weight' => $request->weight,
            'qr_code' => $qrCode,
        ]);

        return response()->json([
            'message' => 'Member created successfully',
            'member' => $member->load('activeMembership'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $member = Member::with(['memberships', 'checkIns', 'payments', 'trainers'])
            ->findOrFail($id);

        $activeMembership = $member->activeMembership;
        if ($activeMembership) {
            $member->status = $activeMembership->end_date >= now() ? 'active' : 'expired';
            $member->days_left = $activeMembership->end_date >= now() 
                ? now()->diffInDays($activeMembership->end_date) 
                : 0;
        }

        return response()->json($member);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:members,email,' . $id,
            'phone' => 'sometimes|string',
            'age' => 'nullable|integer|min:1|max:150',
            'weight' => 'nullable|numeric|min:0',
        ]);

        $member->update($request->only(['name', 'email', 'phone', 'age', 'weight']));

        return response()->json([
            'message' => 'Member updated successfully',
            'member' => $member->load('activeMembership'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return response()->json([
            'message' => 'Member deleted successfully',
        ]);
    }

    /**
     * Renew membership
     */
    public function renewMembership(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'plan_type' => 'required|in:Basic,Standard,Premium',
            'months' => 'required|integer|min:1|max:12',
            'price' => 'required|numeric|min:0',
        ]);

        // Deactivate old memberships
        $member->memberships()->update(['status' => 'expired']);

        // Calculate dates
        $startDate = now();
        $endDate = now()->addMonths($request->months);

        // Create new membership
        $membership = Membership::create([
            'member_id' => $member->id,
            'plan_type' => $request->plan_type,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'price' => $request->price,
            'status' => 'active',
        ]);

        // Create payment record
        $member->payments()->create([
            'amount' => $request->price,
            'payment_date' => now(),
            'type' => 'membership',
        ]);

        return response()->json([
            'message' => 'Membership renewed successfully',
            'membership' => $membership,
        ]);
    }

    /**
     * Get members near expiry
     */
    public function nearExpiry()
    {
        $members = Member::whereHas('memberships', function($query) {
            $query->where('status', 'active')
                  ->where('end_date', '>=', now())
                  ->where('end_date', '<=', now()->addDays(30));
        })
        ->with('activeMembership')
        ->get()
        ->map(function($member) {
            $activeMembership = $member->activeMembership;
            if ($activeMembership) {
                $member->days_left = now()->diffInDays($activeMembership->end_date);
            } else {
                $member->days_left = 0;
            }
            return $member;
        })
        ->filter(function($member) {
            return $member->activeMembership !== null;
        })
        ->sortBy('days_left')
        ->values();

        return response()->json($members);
    }
}
