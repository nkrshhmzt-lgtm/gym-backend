<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Trainer;
use App\Models\CheckIn;
use App\Models\Membership;
use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics
     */
    public function index()
    {
        // Total Active Members
        $totalActiveMembers = Member::whereHas('memberships', function($query) {
            $query->where('status', 'active')
                  ->where('end_date', '>=', now());
        })->count();

        // Expiring Soon (within 30 days)
        $expiringSoon = Member::whereHas('memberships', function($query) {
            $query->where('status', 'active')
                  ->where('end_date', '>=', now())
                  ->where('end_date', '<=', now()->addDays(30));
        })->count();

        // New Members This Month
        $newMembersThisMonth = Member::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Monthly Revenue (from payments this month)
        $monthlyRevenue = Payment::whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        // Total Check-ins Today
        $totalCheckInsToday = CheckIn::whereDate('check_in_time', now())
            ->where('status', 'success')
            ->count();

        // Expired Subscription Attempts Today
        $expiredAttemptsToday = CheckIn::whereDate('check_in_time', now())
            ->where('status', 'expired')
            ->count();

        return response()->json([
            'total_active_members' => $totalActiveMembers,
            'expiring_soon' => $expiringSoon,
            'new_members_this_month' => $newMembersThisMonth,
            'monthly_revenue' => $monthlyRevenue,
            'total_check_ins_today' => $totalCheckInsToday,
            'expired_subscription_attempts' => $expiredAttemptsToday,
        ]);
    }

    /**
     * Get monthly revenue chart data
     */
    public function monthlyRevenue()
    {
        $months = [];
        $revenues = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M');
            
            $revenue = Payment::whereMonth('payment_date', $date->month)
                ->whereYear('payment_date', $date->year)
                ->sum('amount');
            
            $revenues[] = $revenue;
        }

        return response()->json([
            'months' => $months,
            'revenues' => $revenues,
        ]);
    }

    /**
     * Get new subscriptions chart data
     */
    public function newSubscriptions()
    {
        $months = [];
        $subscriptions = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M');
            
            $count = Membership::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            
            $subscriptions[] = $count;
        }

        return response()->json([
            'months' => $months,
            'subscriptions' => $subscriptions,
        ]);
    }

    /**
     * Get gym management statistics
     */
    public function gymStats()
    {
        // Total members
        $totalMembers = Member::count();

        // New members this month
        $newMembersThisMonth = Member::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Revenue from members (membership payments)
        $revenueFromMembers = Payment::where('type', 'membership')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        // Revenue from trainers (training payments)
        $revenueFromTrainers = Payment::where('type', 'training')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        // Revenue per trainer
        $revenuePerTrainer = Trainer::with(['payments' => function($query) {
            $query->where('type', 'training')
                  ->whereMonth('payment_date', now()->month)
                  ->whereYear('payment_date', now()->year);
        }])->get()->map(function($trainer) {
            return [
                'trainer_id' => $trainer->id,
                'trainer_name' => $trainer->name,
                'revenue' => $trainer->payments->sum('amount'),
            ];
        });

        return response()->json([
            'total_members' => $totalMembers,
            'new_members_this_month' => $newMembersThisMonth,
            'revenue_from_members' => $revenueFromMembers,
            'revenue_from_trainers' => $revenueFromTrainers,
            'revenue_per_trainer' => $revenuePerTrainer,
        ]);
    }
}
