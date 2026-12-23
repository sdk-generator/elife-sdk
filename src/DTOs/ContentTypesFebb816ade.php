<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ContentTypesFebb816ade extends DTO
{
    #[Wire('blog-article'), Required, Range(min: 0)]
    public int $blogArticle;

    #[Required, Range(min: 0)]
    public int $collection;

    #[Required, Range(min: 0)]
    public int $correction;

    #[Required, Range(min: 0)]
    public int $editorial;

    #[Wire('expression-concern'), Required, Range(min: 0)]
    public int $expressionConcern;

    #[Required, Range(min: 0)]
    public int $feature;

    #[Required, Range(min: 0)]
    public int $insight;

    #[Required, Range(min: 0)]
    public int $interview;

    #[Wire('labs-post'), Required, Range(min: 0)]
    public int $labsPost;

    #[Wire('podcast-episode'), Required, Range(min: 0)]
    public int $podcastEpisode;

    #[Wire('registered-report'), Required, Range(min: 0)]
    public int $registeredReport;

    #[Wire('replication-study'), Required, Range(min: 0)]
    public int $replicationStudy;

    #[Wire('research-advance'), Required, Range(min: 0)]
    public int $researchAdvance;

    #[Wire('research-article'), Required, Range(min: 0)]
    public int $researchArticle;

    #[Wire('research-communication'), Required, Range(min: 0)]
    public int $researchCommunication;

    #[Required, Range(min: 0)]
    public int $retraction;

    #[Wire('review-article'), Required, Range(min: 0)]
    public int $reviewArticle;

    #[Wire('reviewed-preprint'), Required, Range(min: 0)]
    public int $reviewedPreprint;

    #[Wire('scientific-correspondence'), Required, Range(min: 0)]
    public int $scientificCorrespondence;

    #[Wire('short-report'), Required, Range(min: 0)]
    public int $shortReport;

    #[Wire('tools-resources'), Required, Range(min: 0)]
    public int $toolsResources;
}
