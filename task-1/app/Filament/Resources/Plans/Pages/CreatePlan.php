<?php

namespace App\Filament\Resources\Plans\Pages;

use App\Filament\Resources\Plans\PlanResource;
use App\Models\Plan;
use App\Services\PlanTranslationService;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Throwable;

class CreatePlan extends CreateRecord
{
    protected static string $resource = PlanResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $currentLocale = app()->getLocale();

        // ترجمة محتوى الخطة للغة الثانية
        try {
            $translations = app(PlanTranslationService::class)
                ->translatePlan($data, $currentLocale);

        } catch (Throwable $exception) {

            report($exception);

            Notification::make()
                ->title(
                    $currentLocale === 'ar'
                        ? 'فشلت ترجمة الخطة'
                        : 'Plan translation failed'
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

        // حفظ الخطة وترجماتها
        return DB::transaction(function () use ($data, $translations) {

            $plan = Plan::create(
                Arr::except($data, [
                    'name',
                    'description',
                    'features',
                ])
            );

            foreach ($translations as $locale => $content) {

                $translation = $plan->translateOrNew($locale);

                $translation->name = $content['name'];
                $translation->description = $content['description'];
                $translation->features = $content['features'];
            }

            $plan->save();

            return $plan;
        });
    }
}
