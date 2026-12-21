<?php

namespace Truvoicer\TfPerspectives\Enums;

use Truvoicer\TfPerspectives\Enums\Perspective\PerspectivePageType;
use Truvoicer\TfPerspectives\Enums\Perspective\PerspectivePageTypePreset;

enum SelectDataEnum: string
{
    case PERSPECTIVE_PAGE_TYPE = 'perspective_page_type';
    case PERSPECTIVE_PAGE_TYPE_PRESET = 'perspective_page_type_preset';

    public function label(): string
    {
        return match ($this) {
            self::PERSPECTIVE_PAGE_TYPE => 'Perspective Page Type',
            self::PERSPECTIVE_PAGE_TYPE_PRESET => 'Perspective Page Type Preset',
        };
    }

    public function getEnumClass(): string
    {
        return match ($this) {
            self::PERSPECTIVE_PAGE_TYPE => PerspectivePageType::class,
            self::PERSPECTIVE_PAGE_TYPE_PRESET => PerspectivePageTypePreset::class,
        };
    }
}
