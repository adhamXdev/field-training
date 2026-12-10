<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_sections', function (Blueprint $table) {

            $table->id();

            $table->string('button_url')->default('#pricing');

            $table->string('demo_url')->default('#');

            $table->timestamps();
        });

        Schema::create('hero_section_translations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('hero_section_id')
                ->constrained('hero_sections')
                ->cascadeOnDelete();

            $table->string('locale')->index();

            $table->string('badge_before');
            $table->string('badge_rank');
            $table->string('badge_after');

            $table->string('title');
            $table->string('highlight');
            $table->text('description');

            $table->string('button_text');
            $table->string('demo_text');

            $table->string('trust_1');
            $table->string('trust_2');
            $table->string('trust_3');

            $table->unique(['hero_section_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_section_translations');

        Schema::dropIfExists('hero_sections');
    }
};
