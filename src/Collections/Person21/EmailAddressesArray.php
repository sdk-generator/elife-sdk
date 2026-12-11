<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Person21;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Person21\EmailAddressesDTO> */
final class EmailAddressesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Person21\EmailAddressesDTO::class;
}
