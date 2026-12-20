<?php

namespace Truvoicer\TfPerspectives\Enums;

use Truvoicer\TfPerspectives\Enums\Block\PerspectivesBlockPageMap;

enum SelectDataEnum: string
{
    case PERSPECTIVES_BLOCK_PAGE_MAP = 'perspectives_block_page_map';

    public function label(): string
    {
        return match ($this) {
            self::PERSPECTIVES_BLOCK_PAGE_MAP => 'Perspectives Block Page Map',
        };
    }

    public function getEnumClass(): string
    {
        return match ($this) {
            self::PERSPECTIVES_BLOCK_PAGE_MAP => PerspectivesBlockPageMap::class,
        };
    }
}
