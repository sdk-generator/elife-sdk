<?php
declare(strict_types=1);

namespace ElifeSDK\Enums;

enum TypeId: string
{
    case Director = 'director';
    case EarlyCareer = 'early-career';
    case EthicsCommittee = 'ethics-committee';
    case Executive = 'executive';
    case Leadership = 'leadership';
    case ReviewingEditor = 'reviewing-editor';
    case SeniorEditor = 'senior-editor';
}
