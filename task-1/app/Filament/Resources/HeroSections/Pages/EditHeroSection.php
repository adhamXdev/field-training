<?php

namespace App\Filament\Resources\HeroSections\Pages;

use App\Filament\Resources\HeroSections\HeroSectionResource;
use App\Services\ContentTranslationService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Throwable;

class EditHeroSection extends EditRecord
{
    protected static string $resource = HeroSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    // Load content in the current panel language
    protected function mutateFormDataBeforeFill(array $data): array
    {
        foreach ($this->record->translatedAttributes as $field) {
            $data[$field] = $this->record->{$field};
        }

        return $data;
    }

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model {
        $locale = app()->getLocale();

        $oldTranslation = $record->translate($locale);

        $content = Arr::only(
            $data,
            $record->translatedAttributes
        );

        $changedContent = [];

        // Translate only modified text fields
        foreach ($content as $field => $value) {
            if ($oldTranslation?->{$field} !== $value) {
                $changedContent[$field] = $value;
            }
        }

        $translations = [];

        if (!empty($changedContent)) {
            try {
                $translations = app(ContentTranslationService::class)
                    ->translateContent($changedContent, $locale);

            } catch (Throwable $exception) {
                report($exception);

                Notification::make()
                    ->danger()
                    ->title(
                        $locale === 'ar'
                            ? 'فشلت الترجمة'
                            : 'Translation failed'
                    )
                    ->body(
                        $locale === 'ar'
                            ? 'تحقق من اتصال الإنترنت وحاول مرة أخرى.'
                            : 'Check your internet connection and try again.'
                    )
                    ->send();

                $this->halt();
            }
        }

        // Save content and links together
        return DB::transaction(function () use (
            $record,
            $data,
            $translations
        ) {
            $record->fill(
                Arr::except($data, $record->translatedAttributes)
            );

            foreach ($translations as $language => $fields) {
                $translation = $record->translateOrNew($language);

                $translation->fill($fields);
            }

            $record->save();

            return $record;
        });
    }
}
