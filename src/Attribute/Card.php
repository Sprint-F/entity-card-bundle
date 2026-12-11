<?php

declare(strict_types=1);

namespace SprintF\Bundle\EntityCard\Attribute;

use SprintF\Metadata\Mapping\Attribute\MetadataAttribute;
use Symfony\Component\Translation\TranslatableMessage;
use Symfony\Contracts\Translation\TranslatableInterface;

/**
 * Атрибут, применяющийся к классу сущности, которая будет отображаться в карточке.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class Card extends MetadataAttribute
{
    public readonly TranslatableInterface $label;

    public function __construct(
        /* Отображаемое имя сущности: заголовок карточки */
        TranslatableInterface|string $label = '',
    ) {
        if (is_string($label)) {
            $this->label = new TranslatableMessage($label);
        } else {
            $this->label = $label;
        }
    }

    public function getKey(): string
    {
        return 'card';
    }
}
