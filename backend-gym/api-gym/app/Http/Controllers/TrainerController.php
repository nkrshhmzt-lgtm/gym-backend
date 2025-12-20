<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use App\Models\Member;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Trainer::withCount('members');

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('specialization', 'like', "%{$search}%");
            });
        }

        $trainers = $query->paginate($request->get('per_page', 15));

        return response()->json($trainers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:trainers,email',
            'phone' => 'required|string',
            'specialization' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'salary' => 'nullable|numeric|min:0',
        ]);

        $trainer = Trainer::create($request->all());

        return response()->json([
            'message' => 'Trainer created successfully',
            'trainer' => $trainer,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $trainer = Trainer::with(['members', 'payments'])
            ->withCount('members')
            ->findOrFail($id);

        return response()->json($trainer);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $trainer = Trainer::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:trainers,email,' . $id,
            'phone' => 'sometimes|string',
            'specialization' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'salary' => 'nullable|numeric|min:0',
        ]);

        $trainer->update($request->all());

        return response()->json([
            'message' => 'Trainer updated successfully',
            'trainer' => $trainer,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $trainer = Trainer::findOrFail($id);
        $trainer->delete();

        return response()->json([
            'message' => 'Trainer deleted successfully',
        ]);
    }

    /**
     * Assign member to trainer
     */
    public function assignMember(Request $request, $id)
    {
        $trainer = Trainer::findOrFail($id);

        $request->validate([
            'member_id' => 'required|exists:members,id',
        ]);

        $member = Member::findOrFail($request->member_id);

        // Check if already assigned
        if ($trainer->members->contains($request->member_id)) {
            return response()->json([
                'message' => 'Member is already assigned to this trainer',
            ], 400);
        }

        $trainer->members()->attach($request->member_id);

        return response()->json([
            'message' => 'Member assigned to trainer successfully',
            'trainer' => $trainer->load('members'),
        ]);
    }

    /**
     * Remove member from trainer
     */
    public function removeMember(Request $request, $id)
    {
        $trainer = Trainer::findOrFail($id);

        $request->validate([
            'member_id' => 'required|exists:members,id',
        ]);

        $trainer->members()->detach($request->member_id);

        return response()->json([
            'message' => 'Member removed from trainer successfully',
        ]);
    }

    /**
     * Get trainer's members
     */
    public function members($id)
    {
        $trainer = Trainer::with('members.activeMembership')->findOrFail($id);

        return response()->json([
            'trainer' => $trainer->name,
            'total_members' => $trainer->members->count(),
            'members' => $trainer->members,
        ]);
    }
}
