<?php

namespace App\Http\Controllers;

use App\Models\Concept;
use Illuminate\Http\Request;

class AllConceptsController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Concept::whereHas('domain', fn($q) => $q->where('user_id', $user->id))
            ->with('domain');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $concepts = $query->latest()->get();

        return view('concepts.all', compact('concepts'));
    }
}
