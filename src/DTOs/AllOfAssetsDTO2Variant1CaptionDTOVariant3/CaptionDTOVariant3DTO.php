<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AllOfAssetsDTO2Variant1CaptionDTOVariant3;

final class CaptionDTOVariant3DTO extends \SDKGenerator\Runtime\DTO
{
    public string $id;
    public \ElifeSDK\Collections\TablesArray $tables;
    public \ElifeSDK\Enums\Type\CaptionDTOVariant3Enum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'tables' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \ElifeSDK\Collections\TablesArray::class, 'string')) !== null ? $this->tables = $list : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Type\CaptionDTOVariant3Enum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
