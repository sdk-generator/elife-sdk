<?php
declare(strict_types=1);

namespace ElifeSDK\Enums;

enum AuthorsType: string
{
    case Authors = 'authors';
    case Collaborators = 'collaborators';
    case Sponsors = 'sponsors';
}
