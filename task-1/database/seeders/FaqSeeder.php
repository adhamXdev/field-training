<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        // منع تكرار الأسئلة الموجودة
        if (Faq::exists()) {
            return;
        }

        DB::transaction(function () {

            for ($i = 1; $i <= 6; $i++) {

                $faq = Faq::create([
                    'is_active' => true,
                    'sort_order' => $i,
                ]);

                foreach (['en', 'ar'] as $locale) {

                    $translation = $faq->translateOrNew($locale);

                    $translation->question = Lang::get(
                        "site.faq_{$i}_question",
                        [],
                        $locale
                    );

                    $translation->answer = Lang::get(
                        "site.faq_{$i}_answer",
                        [],
                        $locale
                    );
                }

                $faq->save();
            }
        });
    }
}
