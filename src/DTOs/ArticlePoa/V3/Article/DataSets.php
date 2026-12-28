<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ArticlePoa\V3\Article;

use \ElifeSDK\Collections\{DataSetArray, ParagraphArray};
use \SDKRuntime\Models\DTO;

final class DataSets extends DTO
{
    public ParagraphArray $availability;

    public DataSetArray $generated;

    public DataSetArray $used;
}
