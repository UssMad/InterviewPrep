# Spec — Feature: Concepts CRUD
**US covered:** US5, US6, US7, US8, US9, US10  
**Branch:** `feature/concepts-crud`  
**Date:** 2026-05-11  
**Status:** Ready for Build

---

## What to Build

Full CRUD for the `Concept` model, nested under a Domain.  
A concept is a specific technical topic the user wants to learn and track  
(e.g. "Eloquent N+1 Problem", "PHP Abstract Classes", "MySQL Indexes").

---

## What I Want

- **Index page** `/domains/{domain}/concepts` → list of all concepts in a domain
  - Show: title, difficulty label, status label
  - Quick status change button directly from the list (no form, just a button that cycles status)
  - Filter by status (à revoir / en cours / maîtrisé) via query string `?status=to_review`
  - Links to view detail, edit, delete
- **Show page** `/domains/{domain}/concepts/{concept}` → full concept detail
  - Title, explanation, difficulty label, status label
  - Section below for AI-generated questions (built in next feature)
- **Create form** → title, explanation (textarea), difficulty (select), status defaults to `to_review`
- **Edit form** → same fields, pre-filled
- **Quick status update** → `PATCH /domains/{domain}/concepts/{concept}/status` — cycles through `to_review → in_progress → mastered → to_review`
- **Delete** → with JS confirm dialog
- Soft deletes on concept (deleted_at) — deleted concepts go to archive, not permanent delete

---

## What I Do NOT Want

- Do NOT nest concept routes more than 2 levels deep
- Do NOT show soft-deleted concepts in the normal list
- Do NOT let users access concepts from domains they don't own
- No pagination yet (bonus filter is enough)
- Do NOT build the archived concepts page in this spec — that's a bonus feature
- Do NOT build the AI questions section here — that's the next spec

---

## Database — `concepts` Table

```php
Schema::create('concepts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('domain_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->text('explanation');
    $table->enum('difficulty', ['junior', 'mid', 'senior'])->default('junior');
    $table->enum('status', ['to_review', 'in_progress', 'mastered'])->default('to_review');
    $table->softDeletes(); // deleted_at
    $table->timestamps();
});
```

---

## Model — `Concept`

```php
use SoftDeletes;

protected $fillable = ['title', 'explanation', 'difficulty', 'status', 'domain_id'];

// Relations
public function domain(): BelongsTo { return $this->belongsTo(Domain::class); }
public function generatedQuestions(): HasMany { return $this->hasMany(GeneratedQuestion::class); }

// Accessors
public function getStatusLabelAttribute(): string
{
    return match($this->status) {
        'to_review'   => 'À revoir',
        'in_progress' => 'En cours',
        'mastered'    => 'Maîtrisé',
        default       => 'Inconnu',
    };
}

public function getDifficultyLabelAttribute(): string
{
    return match($this->difficulty) {
        'junior' => 'Junior',
        'mid'    => 'Mid',
        'senior' => 'Senior',
        default  => 'Inconnu',
    };
}
```

---

## Controller — `ConceptController`

Methods: `index`, `create`, `store`, `show`, `edit`, `update`, `updateStatus`, `destroy`

**index** — with optional status filter:
```php
$query = $domain->concepts();

if ($request->filled('status')) {
    $query->where('status', $request->status);
}

$concepts = $query->get();
```

**updateStatus** — cycle logic:
```php
$next = match($concept->status) {
    'to_review'   => 'in_progress',
    'in_progress' => 'mastered',
    'mastered'    => 'to_review',
};
$concept->update(['status' => $next]);
return back()->with('success', 'Statut mis à jour.');
```

**destroy** — soft delete (not permanent):
```php
$concept->delete(); // soft delete via SoftDeletes trait
```

---

## Form Requests

### `StoreConceptRequest`
```php
public function rules(): array
{
    return [
        'title'       => 'required|string|max:150',
        'explanation' => 'required|string|min:20',
        'difficulty'  => 'required|in:junior,mid,senior',
        'status'      => 'sometimes|in:to_review,in_progress,mastered',
    ];
}
```

### `UpdateConceptRequest`
Same rules as Store.

---

## Routes

```php
Route::middleware('auth')->group(function () {
    Route::resource('domains', DomainController::class);

    Route::resource('domains.concepts', ConceptController::class);
    Route::patch('domains/{domain}/concepts/{concept}/status', [ConceptController::class, 'updateStatus'])
        ->name('concepts.updateStatus');
});
```

---

## Files the Agent Should Create

| File | Action |
|---|---|
| `database/migrations/xxxx_create_concepts_table.php` | Create |
| `app/Models/Concept.php` | Create |
| `app/Http/Controllers/ConceptController.php` | Create |
| `app/Http/Requests/StoreConceptRequest.php` | Create |
| `app/Http/Requests/UpdateConceptRequest.php` | Create |
| `resources/views/concepts/index.blade.php` | Create |
| `resources/views/concepts/show.blade.php` | Create |
| `resources/views/concepts/create.blade.php` | Create |
| `resources/views/concepts/edit.blade.php` | Create |
| `routes/web.php` | Update |

---

## What to Verify After Build

- [ ] Concept list shows correct labels (not raw enum values like `to_review`)
- [ ] Filter by status works via `?status=mastered` in URL
- [ ] Quick status button cycles correctly: À revoir → En cours → Maîtrisé → À revoir
- [ ] Creating a concept defaults status to `to_review`
- [ ] Editing updates all fields correctly
- [ ] Deleting soft-deletes (concept still in DB, `deleted_at` is set)
- [ ] Soft-deleted concepts do NOT appear in the list
- [ ] User cannot access concepts from another user's domain
- [ ] No N+1 — verify with Laravel Debugbar on index page
