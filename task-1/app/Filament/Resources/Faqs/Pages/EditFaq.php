<?php

namespace App\Filament\Resources\Faqs\Pages;

use App\Filament\Resources\Faqs\FaqResource;
use App\Services\ContentTranslationService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Throwable;

class EditFaq extends EditRecord
{
    protected static string $resource = FaqResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['question'] = $this->record->question;
        $data['answer'] = $this->record->answer;

        return $data;
    }

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model {

        $currentLocale = app()->getLocale();

        $oldTranslation = $record->translate($currentLocale);

        $contentChanged =
            $oldTranslation?->question !== $data['question'] ||
            $oldTranslation?->answer !== $data['answer'];

        $translations = null;

        if ($contentChanged) {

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
        }

        return DB::transaction(function () use (
            $record,
            $data,
            $translations
        ) {

            $record->fill([
                'is_active' => $data['is_active'],
                'sort_order' => $data['sort_order'],
            ]);

            if ($translations !== null) {

                foreach ($translations as $locale => $content) {

                    $translation = $record->translateOrNew($locale);

                    $translation->question = $content['question'];
                    $translation->answer = $content['answer'];
                }
            }

            $record->save();

            return $record;
        });
    }
}
