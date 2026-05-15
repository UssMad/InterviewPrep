<?php

namespace App\Http\Controllers;

use App\Models\Concept;
use Illuminate\Http\Request;

class ArchiveController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $archivedConcepts = Concept::onlyTrashed()
            ->whereHas('domain', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with('domain')
            ->latest('deleted_at')
            ->get();

        return view('archives.index', compact('archivedConcepts'));
    }

    public function restore($id)
    {
        $user = auth()->user();
        
        $concept = Concept::onlyTrashed()
            ->whereHas('domain', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->findOrFail($id);

        $concept->restore();

        return redirect()->route('archives.index')
            ->with('success', 'Concept restauré avec succès.');
    }
}
