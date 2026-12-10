<?php

namespace App\Services;

use Stichoza\GoogleTranslate\GoogleTranslate;
use RuntimeException;

class PlanTranslationService
{
    public function translatePlan(
        array $data,
        string $sourceLocale
    ): array
    {
        $targetLocale = $sourceLocale === 'ar' ? 'en' : 'ar';

        $translator = new GoogleTranslate();

        $translator->setSource($sourceLocale);
        $translator->setTarget($targetLocale);

        $translate = function (string $text) use ($translator): string {
            $result = $translator->translate($text);

            if ($result === null || trim($result) === '') {
                throw new RuntimeException('Translation failed.');
            }

            return $result;
        };

        return [
            $sourceLocale => [
                'name' => $data['name'],
                'description' => $data['description'],
                'features' => $data['features'],
            ],

            $targetLocale => [
                'name' => $translate($data['name']),

                'description' => $translate($data['description']),

                'features' => array_map(
                    $translate,
                    $data['features']
                ),
            ],
        ];
    }
}
