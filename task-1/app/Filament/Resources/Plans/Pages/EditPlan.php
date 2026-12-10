<?php

namespace App\Filament\Resources\Plans\Pages;

use App\Filament\Resources\Plans\PlanResource;
use App\Services\PlanTranslationService;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Throwable;

class EditPlan extends EditRecord
{
    protected static string $resource = PlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model
    {
        $currentLocale = app()->getLocale();

        $oldTranslation = $record->translate($currentLocale);

        // التحقق من تعديل المحتوى المترجم
        $contentChanged =
            $oldTranslation === null ||
            $oldTranslation->name !== $data['name'] ||
            $oldTranslation->description !== $data['description'] ||
            array_values($oldTranslation->features ?? []) !==
                array_values($data['features']);

        $translations = [];

        // ترجمة المحتوى فقط عند تغييره
        if ($contentChanged) {

            try {

                $translations = app(PlanTranslationService::class)
                    ->translatePlan($data, $currentLocale);

            } catch (Throwable $exception) {

                report($exception);

                Notification::make()
                    ->title(
                        $currentLocale === 'ar'
                            ? 'فشلت ترجمة التعديلات'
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

        // حفظ التعديلات والترجمات
        return DB::transaction(function () use (
            $record,
            $data,
            $translations
        ) {

            $record->fill(
                Arr::except($data, [
                    'name',
                    'description',
                    'features',
                ])
            );

            foreach ($translations as $locale => $content) {

                $translation = $record->translateOrNew($locale);

                $translation->name = $content['name'];
                $translation->description = $content['description'];
                $translation->features = $content['features'];
            }

            $record->save();

            return $record;
        });
    }
}
