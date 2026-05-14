<?php

namespace App\Http\Controllers;

use App\Models\Concept;
use App\Models\Domain;
use App\Models\GeneratedQuestion;
use Illuminate\Support\Facades\Http;

class GeneratedQuestionController extends Controller
{
    public function store(Domain $domain, Concept $concept)
    {
        $domain = auth()->user()->domains()->findOrFail($domain->id);
        $concept = $domain->concepts()->findOrFail($concept->id);

        $response = Http::withoutVerifying()->withHeaders([
            'Authorization' => 'Bearer ' . config('services.groq.key'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
            'model'    => 'llama-3.3-70b-versatile',
            'messages' => [
                [
                    'role'    => 'system',
                    'content' => 'You are a senior technical interviewer. Generate exactly 5 realistic technical interview questions. Return ONLY a valid JSON array of 5 strings. No explanation, no markdown, no preamble.',
                ],
                [
                    'role'    => 'user',
                    'content' => "Generate 5 interview questions for this concept:\nTitle: {$concept->title}\nExplanation: {$concept->explanation}",
                ],
            ],
            'temperature' => 0.7,
        ]);

        if ($response->failed()) {
            return back()->with('error', 'La génération a échoué. Vérifiez votre clé API ou réessayez plus tard.');
        }

        $content = $response->json('choices.0.message.content');

        try {
            $questions = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            return back()->with('error', 'La réponse de l\'IA n\'était pas au format attendu. Réessayez.');
        }

        $concept->generatedQuestions()->create([
            'questions' => $questions,
        ]);

        return redirect()
            ->route('domains.concepts.show', [$domain, $concept])
            ->with('success', '5 questions générées avec succès !');
    }

    public function destroy(Domain $domain, Concept $concept, GeneratedQuestion $generatedQuestion)
    {
        $domain = auth()->user()->domains()->findOrFail($domain->id);
        if ($concept->domain_id !== $domain->id) {
            abort(403);
        }
        $generatedQuestion->delete();

        return back()->with('success', 'Génération supprimée.');
    }
}
