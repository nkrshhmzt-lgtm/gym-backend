<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\CheckIn;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Get revenue growth percentage
     */
    public function revenueGrowth()
    {
        $currentMonth = Payment::whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $lastMonth = Payment::whereMonth('payment_date', now()->subMonth()->month)
            ->whereYear('payment_date', now()->subMonth()->year)
            ->sum('amount');

        $growth = $lastMonth > 0 
            ? (($currentMonth - $lastMonth) / $lastMonth) * 100 
            : 0;

        return response()->json([
            'current_month' => $currentMonth,
            'last_month' => $lastMonth,
            'growth_percentage' => round($growth, 2),
        ]);
    }

    /**
     * Get member growth percentage
     */
    public function memberGrowth()
    {
        $currentMonth = Member::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $lastMonth = Member::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        $growth = $lastMonth > 0 
            ? (($currentMonth - $lastMonth) / $lastMonth) * 100 
            : 0;

        return response()->json([
            'current_month' => $currentMonth,
            'last_month' => $lastMonth,
            'growth_percentage' => round($growth, 2),
        ]);
    }

    /**
     * Get retention rate
     */
    public function retentionRate()
    {
        $totalMembers = Member::count();
        $activeMembers = Member::whereHas('memberships', function($query) {
            $query->where('status', 'active')
                  ->where('end_date', '>=', now());
        })->count();

        $retentionRate = $totalMembers > 0 
            ? ($activeMembers / $totalMembers) * 100 
            : 0;

        return response()->json([
            'total_members' => $totalMembers,
            'active_members' => $activeMembers,
            'retention_rate' => round($retentionRate, 2),
        ]);
    }

    /**
     * Get average attendance
     */
    public function averageAttendance()
    {
        $totalCheckIns = CheckIn::where('status', 'success')->count();
        $totalActiveMembers = Member::whereHas('memberships', function($query) {
            $query->where('status', 'active')
                  ->where('end_date', '>=', now());
        })->count();

        // Calculate average check-ins per active member
        $avgAttendance = $totalActiveMembers > 0 
            ? ($totalCheckIns / $totalActiveMembers) 
            : 0;

        return response()->json([
            'total_check_ins' => $totalCheckIns,
            'total_active_members' => $totalActiveMembers,
            'average_attendance' => round($avgAttendance, 2),
        ]);
    }

    /**
     * Get revenue trend
     */
    public function revenueTrend()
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
     * Get membership activity (new vs cancelled)
     */
    public function membershipActivity()
    {
        $months = [];
        $new = [];
        $cancelled = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M');
            
            // New memberships
            $newCount = Membership::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            
            // Cancelled/Expired memberships
            $cancelledCount = Membership::whereMonth('end_date', $date->month)
                ->whereYear('end_date', $date->year)
                ->where('status', 'expired')
                ->count();
            
            $new[] = $newCount;
            $cancelled[] = $cancelledCount;
        }

        return response()->json([
            'months' => $months,
            'new' => $new,
            'cancelled' => $cancelled,
        ]);
    }

    /**
     * Get membership distribution by plan type
     */
    public function membershipDistribution()
    {
        $distribution = Membership::where('status', 'active')
            ->where('end_date', '>=', now())
            ->selectRaw('plan_type, COUNT(*) as count')
            ->groupBy('plan_type')
            ->get()
            ->map(function($item) {
                return [
                    'plan_type' => $item->plan_type,
                    'count' => $item->count,
                ];
            });

        $total = $distribution->sum('count');

        $distribution = $distribution->map(function($item) use ($total) {
            $item['percentage'] = $total > 0 ? round(($item['count'] / $total) * 100, 2) : 0;
            return $item;
        });

        return response()->json([
            'distribution' => $distribution,
            'total' => $total,
        ]);
    }

    /**
     * Get quick stats
     */
    public function quickStats()
    {
        // Average session duration (assuming 1.2 hours as default)
        $avgSessionDuration = 1.2;

        // Peak hours (6-8 PM based on common gym patterns)
        $peakHours = '6-8 PM';

        // Most popular class (could be based on trainer specializations)
        $mostPopularClass = 'HIIT Training';

        return response()->json([
            'average_session_duration' => $avgSessionDuration,
            'peak_hours' => $peakHours,
            'most_popular_class' => $mostPopularClass,
        ]);
    }

    /**
     * Export all reports
     */
    public function exportAll()
    {
        $reports = [
            'revenue_growth' => $this->revenueGrowth()->getData(true),
            'member_growth' => $this->memberGrowth()->getData(true),
            'retention_rate' => $this->retentionRate()->getData(true),
            'average_attendance' => $this->averageAttendance()->getData(true),
            'revenue_trend' => $this->revenueTrend()->getData(true),
            'membership_activity' => $this->membershipActivity()->getData(true),
            'membership_distribution' => $this->membershipDistribution()->getData(true),
            'quick_stats' => $this->quickStats()->getData(true),
        ];

        return response()->json($reports);
    }
}
