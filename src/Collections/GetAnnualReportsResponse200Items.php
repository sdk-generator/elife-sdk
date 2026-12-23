<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\AnnualReport;
use \TypedArray\TypedCollection;

final class GetAnnualReportsResponse200Items extends TypedCollection
{
    protected AnnualReport $type;
}
