
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // الخطة الرئيسية
        Schema::create('plans', function (Blueprint $table) {
            $table->id();

            $table->string('slug')->unique();

            $table->decimal('monthly_price', 10, 2);
            $table->decimal('annual_monthly_price', 10, 2);

            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });

        // ترجمة للعربي والانجليزي
        Schema::create('plan_translations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('plan_id')
                ->constrained('plans')
                ->cascadeOnDelete();

            $table->string('locale', 5);

            $table->string('name');
            $table->text('description');

            $table->json('features');

            $table->unique(['plan_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_translations');
        Schema::dropIfExists('plans');
    }
};
