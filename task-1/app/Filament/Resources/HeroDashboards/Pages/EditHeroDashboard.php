<?php

namespace App\Filament\Resources\HeroDashboards\Pages;

use App\Filament\Resources\HeroDashboards\HeroDashboardResource;
use App\Services\ContentTranslationService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Throwable;

class EditHeroDashboard extends EditRecord
{
    protected static string $resource = HeroDashboardResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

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

        // Detect modified text fields
        foreach ($content as $field => $value) {
            if ($oldTranslation?->{$field} !== $value) {
                $changedContent[$field] = $value;
            }
        }

        $translations = [];

        // Translate only modified text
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

        // Save numeric values and translations
        return DB::transaction(function () use (
            $record,
            $data,
            $translations
        ) {
            $data['chart_values'] = array_map(
                'intval',
                array_values($data['chart_values'])
            );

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
