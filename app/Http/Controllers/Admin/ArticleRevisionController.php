<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleRevision;
use Illuminate\Http\Request;

class ArticleRevisionController extends Controller
{
    public function index(Request $request)
    {
        $query = ArticleRevision::with(['article', 'user'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('article', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        $revisions = $query->paginate(20)->withQueryString();

        return view('admin.revisions.index', compact('revisions'));
    }

    public function show(ArticleRevision $revision)
    {
        $revision->load(['article', 'user']);

        return view('admin.revisions.show', compact('revision'));
    }
}
