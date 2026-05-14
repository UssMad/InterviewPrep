# AGENTS.md — InterviewPrep

> This file is the primary briefing document for any AI coding agent working on this project.
> Read it entirely before writing any code, creating any file, or running any command.

---

## Project Overview

**InterviewPrep** is a personal Laravel application that helps a developer structure and track their preparation for technical job interviews.

The user can:
- Organize technical knowledge by domain (Laravel, OOP, MySQL, REST API…)
- Write personal explanation notes for each concept
- Track their mastery level per concept
- Generate realistic interview questions via an AI API (Groq)

**Context:** A Moroccan junior web developer has a technical interview in 10 days with a Casablanca SaaS startup. He needs to organize scattered knowledge into a structured, trackable system.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 13 |
| Language | PHP 8.3 |
| Database | MySQL  |
| Frontend | Blade + Tailwind CSS |
| AI API | Groq API (via Laravel Http:: facade) |
| Dev Tools | Laravel Debugbar, Laravel Breeze (auth) |
| Version Control | Git + GitHub |now 

---

## Project Structure & Conventions

### Models & Relations
The app has 4 model levels — always respect this hierarchy:

```
User
 └── Domain (has many)
      └── Concept (has many)
           └── GeneratedQuestion (has many)
```

- `User` hasMany `Domain`
- `Domain` belongsTo `User`, hasMany `Concept`
- `Concept` belongsTo `Domain`, hasMany `GeneratedQuestion`
- `GeneratedQuestion` belongsTo `Concept`

### Naming Conventions
- Models: singular PascalCase → `Domain`, `Concept`, `GeneratedQuestion`
- Tables: plural snake_case → `domains`, `concepts`, `generated_questions`
- Controllers: `DomainController`, `ConceptController`, `GeneratedQuestionController`
- Form Requests: `StoreDomainRequest`, `UpdateDomainRequest`, `StoreConceptRequest`, `UpdateConceptRequest`
- Routes: resourceful where possible, named routes always

### Accessors (mandatory)
Every model that has enum-like fields must have readable accessors:

**Concept model:**
```php
// status: 'to_review' | 'in_progress' | 'mastered'
public function getStatusLabelAttribute(): string
{
    return match($this->status) {
        'to_review'   => 'À revoir',
        'in_progress' => 'En cours',
        'mastered'    => 'Maîtrisé',
        default       => 'Inconnu',
    };
}

// difficulty: 'junior' | 'mid' | 'senior'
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

Always use `$concept->status_label` and `$concept->difficulty_label` in Blade views — never raw enum values.

---

## Strict Rules for the Agent

### ✅ Always Do
- Use **Form Request classes** for ALL validation — never validate inside controllers
- Use **Eloquent relations** — never raw SQL queries
- Use **named routes** everywhere (`route('domains.index')` not `/domains`)
- Eager load relations to **prevent N+1** — always use `->with()` where relations are displayed
- Store the **AI API key in .env only** — reference as `config('services.groq.key')` or `env('GROQ_API_KEY')`
- Save AI results **to the database before returning them** to the view
- Handle AI API errors **gracefully** — display a clean error message, never a blank page or stack trace
- Use **Laravel Http:: facade** for all external API calls — no Guzzle directly, no external AI packages
- Add `@auth` / `@guest` guards in Blade where needed
- Use **soft deletes** on the `Concept` model only (bonus feature)

### ❌ Never Do
- Never put API keys in code files
- Never commit `.env` — `.env.example` only
- Never use `DB::` raw queries when Eloquent can do it
- Never skip Form Requests — not even for simple forms
- Never display raw enum values (`to_review`) in the UI — always use accessors
- Never leave N+1 queries — verify with Debugbar before marking a feature done
- Never install external AI/LLM packages — Http:: only
- Never build a feature without a corresponding spec file in `specs/`

---

## AI Workflow (Plan → Build)

For every feature, the agent must follow this sequence:

1. **Read** the spec file in `specs/` for the feature
2. **Plan mode** — explain what will be created, list files to touch, ask clarifying questions
3. **Wait for confirmation** before writing code
4. **Build mode** — generate the code following all conventions above
5. **Summarize** what was generated and what the developer should verify manually

---

## Git Commit Conventions

Every commit must mention AI usage clearly. Use this format:

```
[AI-assisted] <short description>

- What the agent generated
- What was manually modified and why
```

**Examples:**
```
[AI-assisted] feat: scaffold Domain CRUD with controller and Form Requests
[AI-assisted] feat: add Groq API integration for question generation
[AI-assisted] fix: resolve N+1 on concepts index with eager loading
[manual] fix: correct badge color logic not handled by agent
```

Branches to use:
- `feature/auth`
- `feature/domains-crud`
- `feature/concepts-crud`
- `feature/ai-generation`
- `feature/dashboard` (bonus)

---

## Database — Quick Reference

```
users               → id, name, email, password, timestamps
domains             → id, user_id (FK), name, color, timestamps
concepts            → id, domain_id (FK), title, explanation, difficulty (enum), status (enum), deleted_at, timestamps
generated_questions → id, concept_id (FK), questions (JSON), timestamps
```

- `difficulty` enum values: `junior`, `mid`, `senior`
- `status` enum values: `to_review`, `in_progress`, `mastered`
- `questions` column in `generated_questions`: JSON array of 5 strings
- Soft deletes on `concepts` table only (`deleted_at` column)

---

## Groq API — Integration Reference

**Endpoint:** `https://api.groq.com/openai/v1/chat/completions`

**Laravel Http:: call pattern:**
```php
$response = Http::withHeaders([
    'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
    'Content-Type'  => 'application/json',
])->post('https://api.groq.com/openai/v1/chat/completions', [
    'model'    => 'llama3-8b-8192',
    'messages' => [
        [
            'role'    => 'system',
            'content' => 'You are a senior technical interviewer. Generate exactly 5 realistic technical interview questions in JSON array format. Return only a JSON array of 5 strings, no explanation.',
        ],
        [
            'role'    => 'user',
            'content' => "Generate 5 interview questions for this concept:\nTitle: {$concept->title}\nExplanation: {$concept->explanation}",
        ],
    ],
    'temperature' => 0.7,
]);
```

**Error handling required:**
```php
if ($response->failed()) {
    return back()->with('error', 'La génération a échoué. Veuillez réessayer.');
}
```

---

## What This Agent Should NOT Decide Alone

If any of the following are unclear, **stop and ask** before proceeding:
- Changes to the database schema
- Adding new dependencies (composer or npm packages)
- Modifying existing migrations that may already be run
- Changing the routing structure of an existing feature
- Any logic related to user data isolation (making sure users only see their own data)