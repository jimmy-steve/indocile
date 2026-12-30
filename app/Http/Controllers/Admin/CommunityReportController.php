<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommunityReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CommunityReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'status' => [
                'nullable',
                Rule::in(['pending', 'reviewed', 'resolved', 'dismissed']),
            ],
            'reason' => [
                'nullable',
                Rule::in(['spam', 'harassment', 'inappropriate', 'misinformation', 'other']),
            ],
        ]);

        $reportsQuery = CommunityReport::query()
            ->with([
                'user',
                'post.user',
                'post.room',
                'comment' => fn($query) => $query->withTrashed()->with([
                    'user',
                    'post.user',
                    'post.room',
                ]),
                'reviewer',
            ])
            ->latest();

        if ($request->filled('status')) {
            $reportsQuery->where('status', $request->status);
        }

        if ($request->filled('reason')) {
            $reportsQuery->where('reason', $request->reason);
        }

        $reports = $reportsQuery
            ->paginate(15)
            ->withQueryString();

        $statistics = [
            'total' => CommunityReport::count(),
            'pending' => CommunityReport::where('status', 'pending')->count(),
            'reviewed' => CommunityReport::where('status', 'reviewed')->count(),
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

        if ($validated['status'] === 'pending') {
            $report->reviewed_by = null;
            $report->reviewed_at = null;
        } else {
            $report->reviewed_by = Auth::id();
            $report->reviewed_at = now();
        }

        $report->save();

        return redirect()
            ->route('admin.reports.index', $request->only('status', 'reason'))
            ->with('success', 'Le signalement a été mis à jour.');
    }

    public function show(CommunityReport $report)
    {
        $report->load([
            'user',
            'post.user',
            'post.room',
            'comment' => fn($query) => $query->withTrashed()->with([
                'user',
                'post.user',
                'post.room',
            ]),
            'reviewer',
        ]);

        return view('admin.reports.show', compact('report'));
    }
}
