<?php

declare(strict_types=1);

namespace SprintF\Bundle\EntityCard\Attribute;

use SprintF\Metadata\Mapping\Attribute\MetadataAttribute;
use SprintF\ValueObjects\Value\DefaultValue;
use Symfony\Component\Translation\TranslatableMessage;
use Symfony\Contracts\Translation\TranslatableInterface;

/**
 * Атрибут, применяемый к свойству или геттеру данных сущности.
 * Задает параметры отображения строки карточки сущности.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]
class CardRow extends MetadataAttribute
{
    public readonly TranslatableInterface $label;

    public function __construct(
        /* Отображаемое имя строки карточки сущности */
        TranslatableInterface|string|null $label = null,
        /** @var int Порядок отображения строки в карточке сущности */
        public readonly int $order = 1,
        /** @var string Имя класса-значения для данных, отображаемых в строке карточки */
        public readonly string $valueClass = DefaultValue::class,
        /** @var bool Отображать ли строку, если значение данных пустое? */
        public readonly bool $showIfEmpty = true,
    ) {
        if (is_string($label)) {
            $this->label = new TranslatableMessage($label);
        } else {
            $this->label = $label;
        }
    }

    public function getKey(): string
    {
        return 'row';
    }
}
