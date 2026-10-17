
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('patients')) {
            Schema::create('patients', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                    ->nullable()
                    ->unique()
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->string('name', 100)->nullable();
                $table->integer('age')->nullable();
                $table->string('gender', 20)->nullable();
                $table->string('phone', 20)->nullable();
                $table->date('date_of_birth')->nullable();
                $table->text('address')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('patients', function (Blueprint $table) {
            if (!Schema::hasColumn('patients', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->unique()
                    ->constrained('users')
                    ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('patients', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable();
            }

            if (!Schema::hasColumn('patients', 'address')) {
                $table->text('address')->nullable();
            }

            if (!Schema::hasColumn('patients', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Preserve existing patient data.
        // Do not drop the patients table.
    }
};
