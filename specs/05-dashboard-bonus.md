# Spec — Feature: Dashboard (Bonus)
**US covered:** Bonus — Dashboard de progression  
**Branch:** `feature/dashboard`  
**Date:** 2026-05-11  
**Status:** Ready for Build (after core features done)

---

## What to Build

A homepage dashboard that gives the user an instant overview of their preparation progress.

---

## What I Want

- Page at `/dashboard` (or `/` redirecting there after login)
- Statistics displayed:
  - Total concepts count
  - Concepts by status: how many "À revoir", "En cours", "Maîtrisé"
  - Best mastered domain (highest % of mastered concepts)
  - Domain most needing review (highest % of "à revoir" concepts)
- Simple, readable layout — cards or summary blocks

---

## What I Do NOT Want

- No charts or graphs (keep it simple, no JS libraries needed)
- No real-time updates
- Do NOT load all concept data — use aggregates only (`count`, `where`)
- Do NOT show other users' stats

---

## Controller Logic (DashboardController)

```php
public function index()
{
    $user = auth()->user();

    $totalConcepts = $user->domains()->withCount('concepts')
        ->get()->sum('concepts_count');

    $byStatus = \App\Models\Concept::whereHas('domain', fn($q) => $q->where('user_id', $user->id))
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

    $bestDomain    = $domains->sortByDesc(fn($d) => $d->mastered_count / $d->concepts_count)->first();
    $weakestDomain = $domains->sortByDesc(fn($d) => $d->to_review_count / $d->concepts_count)->first();

    return view('dashboard', compact('totalConcepts', 'byStatus', 'bestDomain', 'weakestDomain'));
}
```

---

## Files the Agent Should Create / Modify

| File | Action |
|---|---|
| `app/Http/Controllers/DashboardController.php` | Create |
| `resources/views/dashboard.blade.php` | Create (or replace Breeze default) |
| `routes/web.php` | Update — point `/dashboard` to DashboardController |

---

## What to Verify After Build

- [ ] Stats are scoped to authenticated user only
- [ ] Status counts are correct (test with known data)
- [ ] Best/weakest domain shows correctly when domains have concepts
- [ ] Page loads with 0 domains/concepts without crashing (empty state)
- [ ] No N+1 — all counts done via withCount + aggregates
