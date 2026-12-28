# eLife SDK for PHP: operations

[All 48 operations](#operation-index) are available under `ElifeSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Item`](../src/DTOs/Annotations/Get/Response200/Items/Item.php) in this SDK.

```php
use \ElifeSDK\DTOs\Annotations\Get\Response200\Items\Item;
```

The [`PersonSnippet`](../src/DTOs/PersonSnippet.php) image uses the same [`IIIFImage`](../src/DTOs/IIIFImage.php) type across routes. Use the shared namespace when updating imports.

```php
use \ElifeSDK\DTOs\{IIIFImage, PersonSnippet};

function portrait(PersonSnippet $person): ?IIIFImage
{
    return $person->image ?? null;
}
```

[`Quote`](../src/DTOs/Quote.php) holds paragraphs. [`PromotionalCollectionQuote`](../src/DTOs/PromotionalCollectionQuote.php) also accepts lists. Choose the type declared by the containing record.

## Enum example

For [`Item`](../src/DTOs/Annotations/Get/Response200/Items/Item.php), check that `access` is set before comparing it with [`AccessLevel`](../src/Enums/AccessLevel.php). This example uses the wire value `public`.

```php
use \ElifeSDK\Enums\AccessLevel;

$matches = isset($record->access) && $record->access === AccessLevel::PublicModel;
```

## Operation index

| Operation | HTTP | Path | Method under `ElifeSDK\Api` |
| --- | --- | --- | --- |
| Get a list of annotations, sorted by date. | GET | `/annotations` | [`AnnotationsApi::get()`](../src/Api/AnnotationsApi.php#L16) |
| Get a list of annual reports, sorted by year. | GET | `/annual-reports` | [`AnnualReportsApi::get()`](../src/Api/AnnualReportsApi.php#L18) |
| Get an annual report. | GET | `/annual-reports/{year}` | [`AnnualReportsApi::getByYear()`](../src/Api/AnnualReportsApi.php#L42) |
| Get a list of articles, sorted by date. | GET | `/articles` | [`ArticlesApi::get()`](../src/Api/ArticlesApi.php#L18) |
| Get an article. | GET | `/articles/{id}` | [`ArticlesApi::getById()`](../src/Api/ArticlesApi.php#L42) |
| Get related articles. | GET | `/articles/{id}/related` | [`Articles\ById\RelatedApi::getById()`](../src/Api/Articles/ById/RelatedApi.php#L16) |
| Get an article history. | GET | `/articles/{id}/versions` | [`Articles\ById\VersionsApi::getById()`](../src/Api/Articles/ById/VersionsApi.php#L20) |
| Get an article. | GET | `/articles/{id}/versions/{version}` | [`Articles\ById\VersionsApi::getByIdAndVersion()`](../src/Api/Articles/ById/VersionsApi.php#L44) |
| BioProtocol protocol data for a specific article | GET | `/bioprotocol/article/{id}` | [`Bioprotocol\ArticleApi::getById()`](../src/Api/Bioprotocol/ArticleApi.php#L15) |
| Get a list of articles, sorted by publication date. | GET | `/blog-articles` | [`BlogArticlesApi::get()`](../src/Api/BlogArticlesApi.php#L17) |
| Get an article. | GET | `/blog-articles/{id}` | [`BlogArticlesApi::getById()`](../src/Api/BlogArticlesApi.php#L41) |
| Get a list of collections, sorted by date. | GET | `/collections` | [`CollectionsApi::get()`](../src/Api/CollectionsApi.php#L17) |
| Get a collection. | GET | `/collections/{id}` | [`CollectionsApi::getById()`](../src/Api/CollectionsApi.php#L41) |
| Get a list of community-relevant content, sorted by date. | GET | `/community` | [`CommunityApi::get()`](../src/Api/CommunityApi.php#L16) |
| Get a list of covers. | GET | `/covers` | [`CoversApi::get()`](../src/Api/CoversApi.php#L16) |
| Get a list of current covers. | GET | `/covers/current` | [`Covers\CurrentApi::get()`](../src/Api/Covers/CurrentApi.php#L15) |
| Get a list of digests, sorted by start date. | GET | `/digests` | [`DigestsApi::get()`](../src/Api/DigestsApi.php#L19) |
| Get a digest. | GET | `/digests/{id}` | [`DigestsApi::getById()`](../src/Api/DigestsApi.php#L43) |
| Upsert a digest. | PUT | `/digests/{id}` | [`DigestsApi::putById()`](../src/Api/DigestsApi.php#L67) |
| Get a list of events, sorted by start date. | GET | `/events` | [`EventsApi::get()`](../src/Api/EventsApi.php#L17) |
| Get an event. | GET | `/events/{id}` | [`EventsApi::getById()`](../src/Api/EventsApi.php#L41) |
| Get highlights list. | GET | `/highlights/{list}` | [`HighlightsApi::getByListModel()`](../src/Api/HighlightsApi.php#L16) |
| Get a list of current highlights. | GET | `/highlights/{list}/current` | [`Highlights\ByListModel\CurrentApi::getByListModel()`](../src/Api/Highlights/ByListModel/CurrentApi.php#L15) |
| Get a list of interviews, sorted by publication date. | GET | `/interviews` | [`InterviewsApi::get()`](../src/Api/InterviewsApi.php#L17) |
| Get an interview. | GET | `/interviews/{id}` | [`InterviewsApi::getById()`](../src/Api/InterviewsApi.php#L41) |
| Get a list of job adverts, sorted by publication date. | GET | `/job-adverts` | [`JobAdvertsApi::get()`](../src/Api/JobAdvertsApi.php#L17) |
| Get a job advert. | GET | `/job-adverts/{id}` | [`JobAdvertsApi::getById()`](../src/Api/JobAdvertsApi.php#L41) |
| Get a list of labs posts, sorted by publication date. | GET | `/labs-posts` | [`LabsPostsApi::get()`](../src/Api/LabsPostsApi.php#L17) |
| Get an post. | GET | `/labs-posts/{id}` | [`LabsPostsApi::getById()`](../src/Api/LabsPostsApi.php#L41) |
| Get citation metrics for a piece of content | GET | `/metrics/{type}/{id}/citations` | [`Metrics\ByType\ById\CitationsApi::getByTypeAndId()`](../src/Api/Metrics/ByType/ById/CitationsApi.php#L16) |
| Get citation metrics for an article version | GET | `/metrics/{type}/{id}/citations/version/{version}` | [`Metrics\ByType\ById\Citations\VersionApi::getByTypeAndIdAndVersion()`](../src/Api/Metrics/ByType/ById/Citations/VersionApi.php#L16) |
| Get a metric for a piece of content | GET | `/metrics/{type}/{id}/{metric}` | [`Metrics\ByType\ByIdApi::getByTypeAndIdAndMetric()`](../src/Api/Metrics/ByType/ByIdApi.php#L17) |
| Get a list of people, sorted by surname then given name. | GET | `/people` | [`PeopleApi::get()`](../src/Api/PeopleApi.php#L17) |
| Get a person. | GET | `/people/{id}` | [`PeopleApi::getById()`](../src/Api/PeopleApi.php#L41) |
| Get a list of episodes, sorted by number. | GET | `/podcast-episodes` | [`PodcastEpisodesApi::get()`](../src/Api/PodcastEpisodesApi.php#L20) |
| Get an episode. | GET | `/podcast-episodes/{number}` | [`PodcastEpisodesApi::getByNumber()`](../src/Api/PodcastEpisodesApi.php#L44) |
| Get a list of press packages, sorted by publication date. | GET | `/press-packages` | [`PressPackagesApi::get()`](../src/Api/PressPackagesApi.php#L17) |
| Get a press package. | GET | `/press-packages/{id}` | [`PressPackagesApi::getById()`](../src/Api/PressPackagesApi.php#L41) |
| Get a list of profiles, sorted by surname then given name. | GET | `/profiles` | [`ProfilesApi::get()`](../src/Api/ProfilesApi.php#L17) |
| Get a profile. | GET | `/profiles/{id}` | [`ProfilesApi::getById()`](../src/Api/ProfilesApi.php#L41) |
| Get a list of promotional collections, sorted by date. | GET | `/promotional-collections` | [`PromotionalCollectionsApi::get()`](../src/Api/PromotionalCollectionsApi.php#L19) |
| Get a promotional collection. | GET | `/promotional-collections/{id}` | [`PromotionalCollectionsApi::getById()`](../src/Api/PromotionalCollectionsApi.php#L43) |
| Get a list of recommendations. | GET | `/recommendations/{type}/{id}` | [`Recommendations\ByTypeApi::getByTypeAndId()`](../src/Api/Recommendations/ByTypeApi.php#L17) |
| Get a list of Reviewed preprints, sorted by date. | GET | `/reviewed-preprints` | [`ReviewedPreprintsApi::get()`](../src/Api/ReviewedPreprintsApi.php#L19) |
| Get a reviewed preprint. | GET | `/reviewed-preprints/{id}` | [`ReviewedPreprintsApi::getById()`](../src/Api/ReviewedPreprintsApi.php#L43) |
| Search. | GET | `/search` | [`SearchApi::get()`](../src/Api/SearchApi.php#L16) |
| Get a list of subjects, sorted by name. | GET | `/subjects` | [`SubjectsApi::get()`](../src/Api/SubjectsApi.php#L17) |
| Get a subject. | GET | `/subjects/{id}` | [`SubjectsApi::getById()`](../src/Api/SubjectsApi.php#L41) |
