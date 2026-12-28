<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\Articles\ById\Versions\ByVersion\Get\Response200\VndElifeArticleVorJson\References\Item;

enum Option3AuthorsType: string
{
    case Authors = 'authors';
    case Collaborators = 'collaborators';
    case Sponsors = 'sponsors';
}
