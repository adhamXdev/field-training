<?php

namespace App\Services;

use Stichoza\GoogleTranslate\GoogleTranslate;
use RuntimeException;

class ContentTranslationService
{
    public function translateContent(
        array $content,
        string $sourceLocale
    ): array {

        if (!in_array($sourceLocale, ['ar', 'en'], true)) {
            throw new RuntimeException('Unsupported language.');
        }

        $targetLocale = $sourceLocale === 'ar' ? 'en' : 'ar';

        $translator = new GoogleTranslate();

        $translator->setSource($sourceLocale);
        $translator->setTarget($targetLocale);

        $translatedContent = [];

        foreach ($content as $field => $value) {

            if (is_array($value)) {

                $translatedContent[$field] = array_map(
                    fn ($text) => $this->translateText($translator, $text),
                    $value
                );

            } else {

                $translatedContent[$field] = $this->translateText(
                    $translator,
                    $value
                );
            }
        }

        return [
            $sourceLocale => $content,
            $targetLocale => $translatedContent,
        ];
    }

    private function translateText(
        GoogleTranslate $translator,
        ?string $text
    ): ?string {

        if ($text === null || trim($text) === '') {
            return $text;
        }

        $result = $translator->translate($text);

        if ($result === null || trim($result) === '') {
            throw new RuntimeException('Translation failed.');
        }

        return $result;
    }
}
