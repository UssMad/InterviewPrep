# Spec — Feature: AI Question Generation (Groq API)
**US covered:** US11, US12, US13  
**Branch:** `feature/ai-generation`  
**Date:** 2026-05-11  
**Status:** Ready for Build

---

## What to Build

Integration with the Groq API to generate 5 realistic technical interview questions  
for a given concept. Questions are saved to the database and displayed with full history.

---

## What I Want

- A **"Générer des questions d'entretien"** button on the concept show page
- Clicking it sends concept title + explanation to Groq API
- Groq returns 5 questions → saved immediately to `generated_questions` table
- Questions displayed below the concept details on the show page
- **History** → all past generations visible, each with its 5 questions and creation date
- **Delete a generation** → remove a batch of questions (the whole generation row)
- Error message displayed if API fails — no blank page, no stack trace

---

## What I Do NOT Want

- Do NOT install any AI/LLM package (no OpenAI PHP, no Prism, nothing) — Http:: facade only
- Do NOT display questions before saving to DB
- Do NOT expose the API key in any view, JS file, or log
- Do NOT make the API call synchronously on page load — only on button click (POST)
- No streaming — wait for full response then save
- No per-question editing — questions are saved as a JSON array, displayed read-only
- Do NOT let users generate questions for another user's concept

---

## Database — `generated_questions` Table

```php
Schema::create('generated_questions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('concept_id')->constrained()->cascadeOnDelete();
    $table->json('questions');
    $table->timestamps();
});
```

---

## Model — `GeneratedQuestion`

```php
protected $fillable = ['concept_id', 'questions'];

protected $casts = [
    'questions' => 'array',
];

public function concept(): BelongsTo
{
    return $this->belongsTo(Concept::class);
}
```

---

## Controller — `GeneratedQuestionController`

Methods: `store`, `destroy`

### `store` — Full logic

```php
public function store(Domain $domain, Concept $concept)
{
    // 1. Authorize ownership
    abort_if($domain->user_id !== auth()->id(), 403);
    abort_if($concept->domain_id !== $domain->id, 403);

    // 2. Call Groq API
    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
        'Content-Type'  => 'application/json',
    ])->post('https://api.groq.com/openai/v1/chat/completions', [
        'model'    => 'llama3-8b-8192',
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

    // 3. Handle failure
    if ($response->failed()) {
        return back()->with('error', 'La génération a échoué. Vérifiez votre clé API ou réessayez plus tard.');
    }

    // 4. Parse response
    $content = $response->json('choices.0.message.content');

    try {
        $questions = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
    } catch (\JsonException $e) {
        return back()->with('error', 'La réponse de l\'IA n\'était pas au format attendu. Réessayez.');
    }

    // 5. Save to DB
    $concept->generatedQuestions()->create([
        'questions' => $questions,
    ]);

    // 6. Redirect back with success
    return redirect()
        ->route('concepts.show', [$domain, $concept])
        ->with('success', '5 questions générées avec succès !');
}
```

### `destroy`

```php
public function destroy(Domain $domain, Concept $concept, GeneratedQuestion $generatedQuestion)
{
    abort_if($concept->domain->user_id !== auth()->id(), 403);
    $generatedQuestion->delete();
    return back()->with('success', 'Génération supprimée.');
}
```

---

## Routes

```php
Route::middleware('auth')->group(function () {
    // ...existing routes...

    Route::post(
        'domains/{domain}/concepts/{concept}/generate',
        [GeneratedQuestionController::class, 'store']
    )->name('questions.generate');

    Route::delete(
        'domains/{domain}/concepts/{concept}/questions/{generatedQuestion}',
        [GeneratedQuestionController::class, 'destroy']
    )->name('questions.destroy');
});
```

---

## .env Setup Required

```env
GROQ_API_KEY=your_key_here
```

Never hardcode this value. Get your key at: https://console.groq.com

---

## Blade — Concept Show Page Updates

The `concepts/show.blade.php` file needs:

1. **Generate button** (POST form):
```html
<form method="POST" action="{{ route('questions.generate', [$domain, $concept]) }}">
    @csrf
    <button type="submit">Générer des questions d'entretien</button>
</form>
```

2. **Error / success flash messages** displayed at top of page

3. **Questions history loop:**
```html
@forelse($concept->generatedQuestions()->latest()->get() as $generation)
    <div>
        <p>Généré le {{ $generation->created_at->format('d/m/Y à H:i') }}</p>
        <ol>
            @foreach($generation->questions as $question)
                <li>{{ $question }}</li>
            @endforeach
        </ol>
        <form method="POST" action="{{ route('questions.destroy', [$domain, $concept, $generation]) }}">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Supprimer cette génération ?')">Supprimer</button>
        </form>
    </div>
@empty
    <p>Aucune question générée pour ce concept.</p>
@endforelse
```

---

## Files the Agent Should Create / Modify

| File | Action |
|---|---|
| `database/migrations/xxxx_create_generated_questions_table.php` | Create |
| `app/Models/GeneratedQuestion.php` | Create |
| `app/Http/Controllers/GeneratedQuestionController.php` | Create |
| `resources/views/concepts/show.blade.php` | Update — add generate button + history |
| `routes/web.php` | Update — add generate + destroy routes |
| `.env.example` | Update — add `GROQ_API_KEY=` |

---

## What to Verify After Build

- [ ] Clicking "Générer" creates a row in `generated_questions` with a JSON array of 5 strings
- [ ] Questions display correctly on the show page after generation
- [ ] Past generations are shown with their date
- [ ] Deleting a generation removes it from the page and the database
- [ ] If GROQ_API_KEY is wrong → clean error message shown, no crash
- [ ] API key is NOT visible in any view source or JS file
- [ ] User cannot generate questions for another user's concept (403 test)
- [ ] No N+1 on concept show page — eager load `generatedQuestions` in controller
