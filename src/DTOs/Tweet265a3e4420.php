<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Tweet265a3e4420 extends DTO
{
    #[Required]
    public string $accountId;

    #[Required]
    public string $accountLabel;

    public bool $conversation;

    #[Required, Pattern('^[1-2][0-9]{3}(-((0[1-9])|(1[0-2]))(-((0[1-9])|([1-2][0-9])|(3[0-1])))?)?$')]
    public string $date;

    #[Required]
    public string $id;

    public bool $mediaCard;

    #[Required, Length(min: 1)]
    public string $text;

    #[Wire('type')]
    public const string TYPE = 'tweet';
}
