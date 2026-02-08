<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('pages.dashboard');
    }

    public function getStats(Request $request)
    {
        try {
            $user = Auth::user();
            $days = $request->get('days', 30);
            $fromDate = $request->get('from');
            $toDate = $request->get('to');

            // Build date range query
            $query = Ticket::query();

            if ($fromDate && $toDate) {
                $query->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $query->where('created_at', '>=', now()->subDays($days));
            }

            // Get base stats
            $totalTickets = $query->count();
            $openTickets = $query->whereIn('status', ['open', 'assigned', 'in_progress'])->count();
            $resolvedTickets = $query->where('status', 'resolved')->count();

            // Calculate SLA compliance
            $slaTickets = Ticket::where('status', 'resolved')
                ->where('created_at', '>=', now()->subDays($days))
                ->get();

            $slaMet = $slaTickets->filter(function ($ticket) {
                return $ticket->resolved_at <= $ticket->created_at->addHours($ticket->sla_hours);
            })->count();

            $slaCompliance = $slaTickets->count() > 0 ?
                round(($slaMet / $slaTickets->count()) * 100, 2) : 100;

            // Calculate average response time
            $avgResponseTime = Ticket::where('status', 'resolved')
                ->where('created_at', '>=', now()->subDays($days))
                ->average(DB::raw('TIMESTAMPDIFF(HOUR, created_at, resolved_at)')) ?? 0;

            // Get trend data
            $trendData = $this->getTicketTrend($days, $fromDate, $toDate);

            // Get status distribution
            $statusData = $this->getStatusDistribution($days, $fromDate, $toDate);

            // Get category distribution
            $categoryData = $this->getCategoryDistribution($days, $fromDate, $toDate);

            // Get priority distribution
            $priorityData = $this->getPriorityDistribution($days, $fromDate, $toDate);

            // Get recent tickets
            $recentTickets = Ticket::with(['user', 'category'])
                ->latest()
                ->limit(10)
                ->get();

            // Get top agents (for admins/support)
            $topAgents = [];
            if ($user->isAdmin() || $user->isITSupport()) {
                $topAgents = $this->getTopAgents($days, $fromDate, $toDate);
            }

            // Get user activity (for regular users)
            $userActivity = [];
            if (!$user->isAdmin() && !$user->isITSupport()) {
                $userActivity = $this->getUserActivity($user->id, $days, $fromDate, $toDate);
            }

            // Get team performance (for admins/support)
            $teamPerformance = [];
            if ($user->isAdmin() || $user->isITSupport()) {
                $teamPerformance = $this->getTeamPerformance($days, $fromDate, $toDate);
            }

            return response()->json([
                'success' => true,
                'stats' => [
                    'totalTickets' => $totalTickets,
                    'openTickets' => $openTickets,
                    'openPercentage' => $totalTickets > 0 ? round(($openTickets / $totalTickets) * 100, 2) : 0,
                    'ticketGrowth' => $this->calculateGrowth($days, $fromDate, $toDate),
                    'avgResponseTime' => round($avgResponseTime, 1),
                    'responseTrend' => $this->calculateResponseTrend($days),
                    'slaCompliance' => $slaCompliance,
                    'slaMet' => $slaMet,
                    'slaTotal' => $slaTickets->count(),
                    'userActivity' => $userActivity,
                ],
                'charts' => [
                    'trend' => $trendData,
                    'status' => $statusData,
                    'categories' => $categoryData,
                    'priorities' => $priorityData,
                    'teamPerformance' => $teamPerformance,
                ],
                'recentTickets' => $recentTickets,
                'topAgents' => $topAgents,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load dashboard data'
            ], 500);
        }
    }

    private function getTicketTrend($days, $fromDate = null, $toDate = null)
    {
        $query = Ticket::query();

        if ($fromDate && $toDate) {
            $startDate = $fromDate;
            $endDate = $toDate;
        } else {
            $startDate = now()->subDays($days);
            $endDate = now();
        }

        $results = $query->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Fill in missing dates
        $labels = [];
        $data = [];

        $currentDate = $startDate;
        while ($currentDate <= $endDate) {
            $dateString = $currentDate->format('Y-m-d');
            $count = $results->where('date', $dateString)->first()->count ?? 0;

            $labels[] = $currentDate->format('M d');
            $data[] = $count;

            $currentDate->addDay();
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    private function getStatusDistribution($days, $fromDate = null, $toDate = null)
    {
        $query = Ticket::query();

        if ($fromDate && $toDate) {
            $query->whereBetween('created_at', [$fromDate, $toDate]);
        } else {
            $query->where('created_at', '>=', now()->subDays($days));
        }

        $results = $query->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        $statusLabels = [
            'open' => 'Open',
            'assigned' => 'Assigned',
            'in_progress' => 'In Progress',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
        ];

        $labels = [];
        $data = [];

        foreach ($statusLabels as $key => $label) {
            $count = $results->where('status', $key)->first()->count ?? 0;
            if ($count > 0) {
                $labels[] = $label;
                $data[] = $count;
            }
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    private function getCategoryDistribution($days, $fromDate = null, $toDate = null)
    {
        $query = Ticket::query();

        if ($fromDate && $toDate) {
            $query->whereBetween('created_at', [$fromDate, $toDate]);
        } else {
            $query->where('created_at', '>=', now()->subDays($days));
        }

        $results = $query->with('category')
            ->select('category_id', DB::raw('COUNT(*) as count'))
            ->groupBy('category_id')
            ->orderByDesc('count')
            ->limit(8)
            ->get();

        $labels = [];
        $data = [];

        foreach ($results as $result) {
            $labels[] = $result->category->name ?? 'Uncategorized';
            $data[] = $result->count;
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    private function getPriorityDistribution($days, $fromDate = null, $toDate = null)
    {
        $query = Ticket::query();

        if ($fromDate && $toDate) {
            $query->whereBetween('created_at', [$fromDate, $toDate]);
        } else {
            $query->where('created_at', '>=', now()->subDays($days));
        }

        $results = $query->select('priority', DB::raw('COUNT(*) as count'))
            ->groupBy('priority')
            ->orderByRaw("FIELD(priority, 'critical', 'high', 'medium', 'low')")
            ->get();

        $priorityLabels = [
            'critical' => 'Critical',
            'high' => 'High',
            'medium' => 'Medium',
            'low' => 'Low',
        ];

        $labels = [];
        $data = [];

        foreach ($priorityLabels as $key => $label) {
            $count = $results->where('priority', $key)->first()->count ?? 0;
            $labels[] = $label;
            $data[] = $count;
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    private function getTopAgents($days, $fromDate = null, $toDate = null)
    {
        $query = Ticket::where('status', 'resolved');

        if ($fromDate && $toDate) {
            $query->whereBetween('resolved_at', [$fromDate, $toDate]);
        } else {
            $query->where('resolved_at', '>=', now()->subDays($days));
        }

        $results = $query->select('assigned_to', DB::raw('COUNT(*) as resolved_count'))
            ->whereNotNull('assigned_to')
            ->groupBy('assigned_to')
            ->orderByDesc('resolved_count')
            ->limit(5)
            ->get();

        $agents = [];
        foreach ($results as $result) {
            $user = User::find($result->assigned_to);
            if ($user) {
                $agents[] = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'department' => $user->department,
                    'avatar' => $user->avatar,
                    'resolved_count' => $result->resolved_count,
                ];
            }
        }

        return $agents;
    }

    private function getUserActivity($userId, $days, $fromDate = null, $toDate = null)
    {
        $query = Ticket::where('user_id', $userId);

        if ($fromDate && $toDate) {
            $query->whereBetween('created_at', [$fromDate, $toDate]);
        } else {
            $query->where('created_at', '>=', now()->subDays($days));
        }

        $total = $query->count();
        $open = $query->whereIn('status', ['open', 'assigned', 'in_progress'])->count();
        $resolved = $query->where('status', 'resolved')->count();

        // Calculate average resolution time for user's resolved tickets
        $avgResolution = Ticket::where('user_id', $userId)
            ->where('status', 'resolved')
            ->where('created_at', '>=', now()->subDays($days))
            ->average(DB::raw('TIMESTAMPDIFF(HOUR, created_at, resolved_at)')) ?? 0;

        return [
            'total' => $total,
            'open' => $open,
            'resolved' => $resolved,
            'avgResolution' => round($avgResolution, 1),
        ];
    }

    private function getTeamPerformance($days, $fromDate = null, $toDate = null)
    {
        $agents = User::whereIn('role', ['it_support', 'it_operator', 'admin'])
            ->where('id', '!=', Auth::id())
            ->get();

        $labels = [];
        $data = [];

        foreach ($agents as $agent) {
            $query = Ticket::where('assigned_to', $agent->id)
                ->where('status', 'resolved');

            if ($fromDate && $toDate) {
                $query->whereBetween('resolved_at', [$fromDate, $toDate]);
            } else {
                $query->where('resolved_at', '>=', now()->subDays($days));
            }

            $resolvedCount = $query->count();

            if ($resolvedCount > 0) {
                $labels[] = $agent->name;
                $data[] = $resolvedCount;
            }
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    private function calculateGrowth($days, $fromDate = null, $toDate = null)
    {
        $currentPeriodQuery = Ticket::query();
        $previousPeriodQuery = Ticket::query();

        if ($fromDate && $toDate) {
            // For custom date range, compare with previous period of same length
            $currentStart = $fromDate;
            $currentEnd = $toDate;

            $interval = strtotime($toDate) - strtotime($fromDate);
            $previousStart = date('Y-m-d', strtotime($fromDate) - $interval);
            $previousEnd = date('Y-m-d', strtotime($fromDate) - 1);

            $currentPeriodQuery->whereBetween('created_at', [$currentStart, $currentEnd]);
            $previousPeriodQuery->whereBetween('created_at', [$previousStart, $previousEnd]);
        } else {
            $currentPeriodQuery->where('created_at', '>=', now()->subDays($days));
            $previousPeriodQuery->whereBetween('created_at', [now()->subDays($days * 2), now()->subDays($days)]);
        }

        $currentCount = $currentPeriodQuery->count();
        $previousCount = $previousPeriodQuery->count();

        if ($previousCount === 0) {
            return $currentCount > 0 ? 100 : 0;
        }

        return round((($currentCount - $previousCount) / $previousCount) * 100, 2);
    }

    private function calculateResponseTrend($days)
    {
        $currentAvg = Ticket::where('status', 'resolved')
            ->where('created_at', '>=', now()->subDays($days))
            ->average(DB::raw('TIMESTAMPDIFF(HOUR, created_at, resolved_at)')) ?? 0;

        $previousAvg = Ticket::where('status', 'resolved')
            ->whereBetween('created_at', [now()->subDays($days * 2), now()->subDays($days)])
            ->average(DB::raw('TIMESTAMPDIFF(HOUR, created_at, resolved_at)')) ?? 0;

        if ($previousAvg === 0) {
            return $currentAvg === 0 ? 0 : -100;
        }

        $improvement = (($previousAvg - $currentAvg) / $previousAvg) * 100;
        return round($improvement, 2);
    }
}