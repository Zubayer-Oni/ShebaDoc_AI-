<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'doctor_id')) {
                $table->foreignId('doctor_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('doctors')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('appointments', 'ai_triage_note')) {
                $table->text('ai_triage_note')->nullable()->after('symptoms');
            }

            if (!Schema::hasColumn('appointments', 'consultation_notes')) {
                $table->text('consultation_notes')->nullable()->after('ai_triage_note');
            }

            if (!Schema::hasColumn('appointments', 'meeting_link')) {
                $table->string('meeting_link', 255)->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'doctor_id')) {
                $table->dropConstrainedForeignId('doctor_id');
            }

            $columns = array_filter(
                ['ai_triage_note', 'consultation_notes', 'meeting_link'],
                fn ($col) => Schema::hasColumn('appointments', $col)
            );

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
