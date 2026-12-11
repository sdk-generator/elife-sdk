<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Responses\Profiles\ById\Get\AllOfResponse;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Responses\Profiles\ById\Get\AllOfResponse\EmailAddressesResponse> */
final class EmailAddressesResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Profiles\ById\Get\AllOfResponse\EmailAddressesResponse::class;
}
