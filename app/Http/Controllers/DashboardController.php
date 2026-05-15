<?php

namespace App\Http\Controllers;

use App\Models\Concept;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalConcepts = $user->domains()->withCount('concepts')
            ->get()->sum('concepts_count');

        $byStatus = Concept::whereHas('domain', fn($q) => $q->where('user_id', $user->id))
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $domains = $user->domains()
            ->withCount([
                'concepts',
                'concepts as mastered_count' => fn($q) => $q->where('status', 'mastered'),
                'concepts as to_review_count' => fn($q) => $q->where('status', 'to_review'),
            ])
            ->having('concepts_count', '>', 0)
            ->get();

        $bestDomain = $domains->sortByDesc(fn($d) => $d->concepts_count > 0 ? $d->mastered_count / $d->concepts_count : 0)->first();
        $weakestDomain = $domains->sortByDesc(fn($d) => $d->concepts_count > 0 ? $d->to_review_count / $d->concepts_count : 0)->first();

        return view('dashboard', compact('totalConcepts', 'byStatus', 'bestDomain', 'weakestDomain', 'domains'));
    }
}
