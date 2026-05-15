# Spec — Feature: Domains CRUD
**US covered:** US2, US3, US4  
**Branch:** `feature/domains-crud`  
**Date:** 2026-05-11  
**Status:** Ready for Build

---

## What to Build

Full CRUD for the `Domain` model.  
A domain is a technical knowledge area (e.g. "Laravel ORM", "PHP OOP", "MySQL").  
Each domain belongs to the authenticated user and displays concept progress stats.

---

## What I Want

- **Index page** `/domains` → list of all user's domains, each showing:
  - Domain name
  - Colored badge (using the domain's `color` field)
  - Total concept count
  - Mastered concept count (status = `mastered`)
  - Links to edit, delete, and view concepts
- **Create form** → name + color picker (simple text input for hex color or Tailwind color name)
- **Edit form** → same fields, pre-filled
- **Delete** → with confirmation (JS `confirm()` dialog is enough, no modal needed)
- All queries scoped to `auth()->user()->domains()`

---

## What I Do NOT Want

- No pagination needed (a user won't have hundreds of domains)
- No search or filter on this page
- Do NOT load all concepts with their data — only counts (use `withCount`)
- Do NOT allow a user to see or modify another user's domains
- No domain-level soft delete (only concepts have soft deletes)

---

## Database — `domains` Table

```php
Schema::create('domains', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('name');
    $table->string('color')->default('#6366f1'); // default indigo
    $table->timestamps();
});
```

---

## Model — `Domain`

```php
// Fillable
protected $fillable = ['name', 'color', 'user_id'];

// Relations
public function user(): BelongsTo { return $this->belongsTo(User::class); }
public function concepts(): HasMany { return $this->hasMany(Concept::class); }
```

---

## Controller — `DomainController`

Methods needed: `index`, `create`, `store`, `edit`, `update`, `destroy`

**index** — must use `withCount`:
```php
$domains = auth()->user()->domains()
    ->withCount(['concepts', 'concepts as mastered_count' => fn($q) => $q->where('status', 'mastered')])
    ->get();
```

**store / update** — delegate to Form Request, then:
```php
auth()->user()->domains()->create($request->validated());
```

**destroy** — verify ownership before deleting:
```php
$domain->delete(); // cascades to concepts via FK
```

---

## Form Requests

### `StoreDomainRequest`
```php
public function rules(): array
{
    return [
        'name'  => 'required|string|max:100',
        'color' => 'required|string|max:20',
    ];
}

public function authorize(): bool { return true; }
```

### `UpdateDomainRequest`
Same rules as Store.

---

## Routes

```php
Route::middleware('auth')->group(function () {
    Route::resource('domains', DomainController::class);
});
```

---

## Files the Agent Should Create

| File | Action |
|---|---|
| `database/migrations/xxxx_create_domains_table.php` | Create |
| `app/Models/Domain.php` | Create |
| `app/Http/Controllers/DomainController.php` | Create |
| `app/Http/Requests/StoreDomainRequest.php` | Create |
| `app/Http/Requests/UpdateDomainRequest.php` | Create |
| `resources/views/domains/index.blade.php` | Create |
| `resources/views/domains/create.blade.php` | Create |
| `resources/views/domains/edit.blade.php` | Create |
| `routes/web.php` | Update — add resource route |

---

## What to Verify After Build

- [ ] Domains list shows correct total and mastered counts (check with Debugbar — must be 2 queries max)
- [ ] Creating a domain saves it with correct `user_id`
- [ ] Editing updates name and color correctly
- [ ] Deleting a domain also deletes its concepts (cascade)
- [ ] Logged-in user cannot access another user's domain (test manually with 2 accounts)
- [ ] Color badge renders visibly in the list
- [ ] No N+1 — verify with Laravel Debugbar
