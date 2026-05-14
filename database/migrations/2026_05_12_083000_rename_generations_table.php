<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('generations', 'generated_questions');
    }

    public function down(): void
    {
        Schema::rename('generated_questions', 'generations');
    }
};
