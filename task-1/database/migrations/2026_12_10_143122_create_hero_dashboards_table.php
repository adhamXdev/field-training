<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_dashboards', function (Blueprint $table) {
            $table->id();

            // Chart bars
            $table->json('chart_values');

            // Dashboard statistics
            $table->unsignedInteger('task_rate')->default(94);
            $table->decimal('active_users', 8, 2)->default(2.4);
            $table->unsignedInteger('saved_hours')->default(18);

            // Statistics changes
            $table->integer('task_rate_change')->default(12);
            $table->integer('active_users_change')->default(8);
            $table->integer('saved_hours_change')->default(24);

            // Output improvement
            $table->integer('output_percentage')->default(34);

            $table->timestamps();
        });

        Schema::create('hero_dashboard_translations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('hero_dashboard_id')
                ->constrained('hero_dashboards')
                ->cascadeOnDelete();

            $table->string('locale')->index();

            $table->string('title');
            $table->string('live');
            $table->string('task_rate_label');
            $table->string('active_users_label');
            $table->string('saved_label');
            $table->string('integration');
            $table->string('slack');
            $table->string('output_label');

            $table->unique(['hero_dashboard_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_dashboard_translations');
        Schema::dropIfExists('hero_dashboards');
    }
};
