<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response200;

use \stdClass;
use \ElifeSDK\Collections\{AssetFileArray, ParagraphArray, ReviewerArray, Strings, SubjectSnippetArray};
use \ElifeSDK\Collections\ArticlePoa\V4\Article\Authors;
use \ElifeSDK\Collections\Articles\ById\Versions\ByVersion\Get\Response200\VndElifeArticleVorJson\{
    Acknowledgements, Appendices, Body, PublicReviews, References
};
use \ElifeSDK\DTOs\ArticleHistory\V1\Versions\ArticlePoASnippet\Image;
use \ElifeSDK\DTOs\ArticlePoa\V4\Funding;
use \ElifeSDK\DTOs\ArticlePoa\V4\Article\DataSets;
use \ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response200\VndElifeArticleVorJson\{
    AbstractModel, AuthorResponse, DecisionLetter, Digest, EditorEvaluation, RecommendationsForAuthors
};
use \ElifeSDK\DTOs\HasElifeAssessment\ElifeAssessment;
use \ElifeSDK\Enums\{
    DigestSnippetStage, PromotionalCollectionArticleVoRSnippetStatus, PromotionalCollectionArticleVoRSnippetType
};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class VndElifeArticleVorJson extends DTO
{
    #[Length(min: 1)]
    public string $authorLine;

    #[Required, Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Length(min: 1)]
    public string $elocationId;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public Image $image;

    public string $pdf;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    public Strings $researchOrganisms;

    #[Required]
    public DigestSnippetStage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public SubjectSnippetArray $subjects;

    #[Required, Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Required]
    public PromotionalCollectionArticleVoRSnippetType $type;

    #[Required, Range(min: 1)]
    public int $version;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $versionDate;

    #[Required, Range(min: 1)]
    public int $volume;

    public ElifeAssessment $elifeAssessment;

    public Strings $curationLabels;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doiVersion;

    public string $figuresPdf;

    #[Length(min: 1)]
    public string $impactStatement;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $reviewedDate;

    public PromotionalCollectionArticleVoRSnippetStatus $status;

    public AbstractModel $abstract;

    public AssetFileArray $additionalFiles;

    #[Length(min: 1)]
    public Authors $authors;

    #[Required]
    public stdClass $copyright;

    public DataSets $dataSets;

    #[Length(min: 1)]
    public ParagraphArray $ethics;

    public Funding $funding;

    #[Range(min: 1)]
    public int $issue;

    public ReviewerArray $reviewers;

    public string $xml;

    #[Length(min: 1)]
    public Acknowledgements $acknowledgements;

    public Appendices $appendices;

    public AuthorResponse $authorResponse;

    #[Required, Length(min: 1)]
    public Body $body;

    public DecisionLetter $decisionLetter;

    public Digest $digest;

    public EditorEvaluation $editorEvaluation;

    public Strings $keywords;

    #[Length(min: 1)]
    public PublicReviews $publicReviews;

    public RecommendationsForAuthors $recommendationsForAuthors;

    public References $references;
}
