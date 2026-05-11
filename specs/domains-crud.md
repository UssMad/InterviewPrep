# Spec: Domains CRUD (US2, US3, US4)

## Objective
Implement a full CRUD for Technical Domains where users can organize their interview topics.

## Technical Constraints
- **Model:** `Domain` (name, color, user_id).
- **Relationships:** A Domain `belongsTo` a User. A User `hasMany` Domains.
- **Validation:** Name is required (max 50), Color is required (hex format).
- **UI:** Use Blade templates and Tailwind CSS (already included with Breeze).
- **Security:** A user can only see, edit, or delete their own domains (use Policies or `Auth::user()->domains`).

## Tasks
1. Migration for `domains` table.
2. `Domain` Model with `$fillable` and relationship.
3. `DomainController` with index, create, store, edit, update, destroy.
4. Form Request for validation (`StoreDomainRequest`).
5. Blade Views:
   - `index.blade.php`: List of domains with concept counters.
   - `create.blade.php` & `edit.blade.php`: Forms with color picker.