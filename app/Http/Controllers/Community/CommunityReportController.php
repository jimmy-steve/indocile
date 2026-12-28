<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommunityReport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommunityReportController extends Controller
{
    public function index(Request $request)
    {
        $query = CommunityReport::with([
            'user',
            'post.user',
            'comment.user',
            'comment.post',
            'reviewer',
        ])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('reason')) {
            $query->where('reason', $request->reason);
        }

        $reports = $query->paginate(20)->withQueryString();

        $statistics = [
            'total' => CommunityReport::count(),
            'pending' => CommunityReport::where('status', 'pending')->count(),
            'resolved' => CommunityReport::where('status', 'resolved')->count(),
            'dismissed' => CommunityReport::where('status', 'dismissed')->count(),
        ];

        return view('admin.reports.index', compact(
            'reports',
            'statistics'
        ));
    }

    public function update(Request $request, CommunityReport $report)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['pending', 'reviewed', 'resolved', 'dismissed']),
            ],
        ]);

        $report->status = $validated['status'];
        $report->reviewed_by = auth()->id();
        $report->reviewed_at = now();
        $report->save();

        return back()->with('success', 'Signalement mis à jour.');
    }
}
