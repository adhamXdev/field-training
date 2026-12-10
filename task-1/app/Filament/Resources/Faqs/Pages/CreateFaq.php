<?php

namespace App\Filament\Resources\Faqs\Pages;

use App\Filament\Resources\Faqs\FaqResource;
use App\Models\Faq;
use App\Services\ContentTranslationService;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Throwable;

class CreateFaq extends CreateRecord
{
    protected static string $resource = FaqResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $currentLocale = app()->getLocale();

        try {

            $translations = app(ContentTranslationService::class)
                ->translateContent([
                    'question' => $data['question'],
                    'answer' => $data['answer'],
                ], $currentLocale);

        } catch (Throwable $exception) {

            report($exception);

            Notification::make()
                ->title(
                    $currentLocale === 'ar'
                        ? 'فشلت الترجمة'
                        : 'Translation failed'
                )
                ->body(
                    $currentLocale === 'ar'
                        ? 'تحقق من اتصال الإنترنت وحاول مرة أخرى.'
                        : 'Check your internet connection and try again.'
                )
                ->danger()
                ->send();

            $this->halt();
        }

        return DB::transaction(function () use ($data, $translations) {

            $faq = Faq::create([
                'is_active' => $data['is_active'],
                'sort_order' => $data['sort_order'],
            ]);

            foreach ($translations as $locale => $content) {

                $translation = $faq->translateOrNew($locale);

                $translation->question = $content['question'];
                $translation->answer = $content['answer'];
            }

            $faq->save();

            return $faq;
        });
    }
}
