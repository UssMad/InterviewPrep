<?php

namespace App\Http\Controllers;

use App\Models\Concept;
use App\Models\Domain;
use App\Http\Requests\StoreConceptRequest;
use App\Http\Requests\UpdateConceptRequest;
use Illuminate\Http\Request;

class ConceptController extends Controller
{
    public function index(Request $request, Domain $domain)
    {
        $domain = auth()->user()->domains()->findOrFail($domain->id);

        $query = $domain->concepts();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $concepts = $query->get();

        return view('concepts.index', compact('domain', 'concepts'));
    }

    public function create(Domain $domain)
    {
        $domain = auth()->user()->domains()->findOrFail($domain->id);

        return view('concepts.create', compact('domain'));
    }

    public function store(StoreConceptRequest $request, Domain $domain)
    {
        $domain = auth()->user()->domains()->findOrFail($domain->id);
        $domain->concepts()->create($request->validated());

        return redirect()->route('domains.concepts.index', $domain)
            ->with('success', 'Concept créé avec succès.');
    }

    public function show(Domain $domain, Concept $concept)
    {
        $domain = auth()->user()->domains()->findOrFail($domain->id);
        $concept = $domain->concepts()->with('generatedQuestions')->findOrFail($concept->id);

        return view('concepts.show', compact('domain', 'concept'));
    }

    public function edit(Domain $domain, Concept $concept)
    {
        $domain = auth()->user()->domains()->findOrFail($domain->id);
        $concept = $domain->concepts()->findOrFail($concept->id);

        return view('concepts.edit', compact('domain', 'concept'));
    }

    public function update(UpdateConceptRequest $request, Domain $domain, Concept $concept)
    {
        $domain = auth()->user()->domains()->findOrFail($domain->id);
        $concept = $domain->concepts()->findOrFail($concept->id);
        $concept->update($request->validated());

        return redirect()->route('domains.concepts.index', $domain)
            ->with('success', 'Concept mis à jour.');
    }

    public function updateStatus(Domain $domain, Concept $concept)
    {
        $domain = auth()->user()->domains()->findOrFail($domain->id);
        $concept = $domain->concepts()->findOrFail($concept->id);

        $next = match($concept->status) {
            'to_review'   => 'in_progress',
            'in_progress' => 'mastered',
            'mastered'    => 'to_review',
            default       => 'to_review',
        };

        $concept->update(['status' => $next]);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(Domain $domain, Concept $concept)
    {
        $domain = auth()->user()->domains()->findOrFail($domain->id);
        $concept = $domain->concepts()->findOrFail($concept->id);
        $concept->delete();

        return redirect()->route('domains.concepts.index', $domain)
            ->with('success', 'Concept supprimé.');
    }
}
