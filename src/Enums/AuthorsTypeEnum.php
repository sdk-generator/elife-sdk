<?php

declare(strict_types=1);

namespace ElifeSDK\Enums;

/**
 * Used by:
 * - AllOfAllOfArticleVorResponseReferencesResponseVariant3.AuthorsType
 * - AllOfAllOfArticleVorResponseReferencesResponse2Variant3.AuthorsType
 */
enum AuthorsTypeEnum: string
{
    case Authors = 'authors';
    case Collaborators = 'collaborators';
    case Sponsors = 'sponsors';
}
