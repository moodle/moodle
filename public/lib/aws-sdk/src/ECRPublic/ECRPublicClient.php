<?php
namespace Aws\ECRPublic;

use Aws\AwsClient;

/**
 * This client is used to interact with the **Amazon Elastic Container Registry Public** service.
 * @method \Aws\Result associateRepositories(array $args = [])
 * @phpstan-method \Aws\Result associateRepositories(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     associatedRepositoryName?: string,
 *     associatedRepositoryType?: 'FREE'|'PREMIUM',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise associateRepositoriesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise associateRepositoriesAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     associatedRepositoryName?: string,
 *     associatedRepositoryType?: 'FREE'|'PREMIUM',
 *     ...,
 * } $args = [])
 * @method \Aws\Result batchCheckLayerAvailability(array $args = [])
 * @phpstan-method \Aws\Result batchCheckLayerAvailability(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     layerDigests?: list<string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise batchCheckLayerAvailabilityAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchCheckLayerAvailabilityAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     layerDigests?: list<string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result batchDeleteImage(array $args = [])
 * @phpstan-method \Aws\Result batchDeleteImage(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     imageIds?: list<array{imageDigest?: string, imageTag?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise batchDeleteImageAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchDeleteImageAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     imageIds?: list<array{imageDigest?: string, imageTag?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result completeLayerUpload(array $args = [])
 * @phpstan-method \Aws\Result completeLayerUpload(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     uploadId?: string,
 *     layerDigests?: list<string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise completeLayerUploadAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise completeLayerUploadAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     uploadId?: string,
 *     layerDigests?: list<string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createPremiumRepository(array $args = [])
 * @phpstan-method \Aws\Result createPremiumRepository(array{
 *     repositoryName?: string,
 *     catalogData?: array{
 *         description?: string,
 *         architectures?: list<string>,
 *         operatingSystems?: list<string>,
 *         logoImageBlob?: string|resource|\Psr\Http\Message\StreamInterface,
 *         aboutText?: string,
 *         usageText?: string,
 *         categories?: list<'AI_ML'|'APPLICATION_RUNTIMES'|'BASE_IMAGES'|'CI_CD_TOOLS'|'DATABASES'|'KUBERNETES_EXTENSIONS'|'MONITORING'|'NETWORKING'|'SECURITY'|'STREAMING'|'WEB_SERVERS'>,
 *         ...,
 *     },
 *     marketplaceProducts?: list<string>,
 *     tags?: list<array{Key?: string, Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createPremiumRepositoryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createPremiumRepositoryAsync(array{
 *     repositoryName?: string,
 *     catalogData?: array{
 *         description?: string,
 *         architectures?: list<string>,
 *         operatingSystems?: list<string>,
 *         logoImageBlob?: string|resource|\Psr\Http\Message\StreamInterface,
 *         aboutText?: string,
 *         usageText?: string,
 *         categories?: list<'AI_ML'|'APPLICATION_RUNTIMES'|'BASE_IMAGES'|'CI_CD_TOOLS'|'DATABASES'|'KUBERNETES_EXTENSIONS'|'MONITORING'|'NETWORKING'|'SECURITY'|'STREAMING'|'WEB_SERVERS'>,
 *         ...,
 *     },
 *     marketplaceProducts?: list<string>,
 *     tags?: list<array{Key?: string, Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createRepository(array $args = [])
 * @phpstan-method \Aws\Result createRepository(array{
 *     repositoryName?: string,
 *     catalogData?: array{
 *         description?: string,
 *         architectures?: list<string>,
 *         operatingSystems?: list<string>,
 *         logoImageBlob?: string|resource|\Psr\Http\Message\StreamInterface,
 *         aboutText?: string,
 *         usageText?: string,
 *         categories?: list<'AI_ML'|'APPLICATION_RUNTIMES'|'BASE_IMAGES'|'CI_CD_TOOLS'|'DATABASES'|'KUBERNETES_EXTENSIONS'|'MONITORING'|'NETWORKING'|'SECURITY'|'STREAMING'|'WEB_SERVERS'>,
 *         ...,
 *     },
 *     tags?: list<array{Key?: string, Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createRepositoryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createRepositoryAsync(array{
 *     repositoryName?: string,
 *     catalogData?: array{
 *         description?: string,
 *         architectures?: list<string>,
 *         operatingSystems?: list<string>,
 *         logoImageBlob?: string|resource|\Psr\Http\Message\StreamInterface,
 *         aboutText?: string,
 *         usageText?: string,
 *         categories?: list<'AI_ML'|'APPLICATION_RUNTIMES'|'BASE_IMAGES'|'CI_CD_TOOLS'|'DATABASES'|'KUBERNETES_EXTENSIONS'|'MONITORING'|'NETWORKING'|'SECURITY'|'STREAMING'|'WEB_SERVERS'>,
 *         ...,
 *     },
 *     tags?: list<array{Key?: string, Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deletePremiumRepository(array $args = [])
 * @phpstan-method \Aws\Result deletePremiumRepository(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deletePremiumRepositoryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deletePremiumRepositoryAsync(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \Aws\Result deletePremiumRepositoryPolicy(array $args = [])
 * @phpstan-method \Aws\Result deletePremiumRepositoryPolicy(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deletePremiumRepositoryPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deletePremiumRepositoryPolicyAsync(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \Aws\Result deleteRepository(array $args = [])
 * @phpstan-method \Aws\Result deleteRepository(array{registryId?: string, repositoryName?: string, force?: bool, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteRepositoryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteRepositoryAsync(array{registryId?: string, repositoryName?: string, force?: bool, ...} $args = [])
 * @method \Aws\Result deleteRepositoryPolicy(array $args = [])
 * @phpstan-method \Aws\Result deleteRepositoryPolicy(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteRepositoryPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteRepositoryPolicyAsync(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \Aws\Result describeEntitledImageTags(array $args = [])
 * @phpstan-method \Aws\Result describeEntitledImageTags(array{repositoryName?: string, registryAlias?: string, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise describeEntitledImageTagsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise describeEntitledImageTagsAsync(array{repositoryName?: string, registryAlias?: string, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result describeEntitledImages(array $args = [])
 * @phpstan-method \Aws\Result describeEntitledImages(array{
 *     repositoryName?: string,
 *     registryAlias?: string,
 *     imageIds?: list<array{imageDigest?: string, imageTag?: string, ...}>,
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise describeEntitledImagesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise describeEntitledImagesAsync(array{
 *     repositoryName?: string,
 *     registryAlias?: string,
 *     imageIds?: list<array{imageDigest?: string, imageTag?: string, ...}>,
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result describeEntitledRepositories(array $args = [])
 * @phpstan-method \Aws\Result describeEntitledRepositories(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise describeEntitledRepositoriesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise describeEntitledRepositoriesAsync(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result describeImageScanFindings(array $args = [])
 * @phpstan-method \Aws\Result describeImageScanFindings(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     imageId?: array{imageDigest?: string, imageTag?: string, ...},
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise describeImageScanFindingsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise describeImageScanFindingsAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     imageId?: array{imageDigest?: string, imageTag?: string, ...},
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result describeImageTags(array $args = [])
 * @phpstan-method \Aws\Result describeImageTags(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise describeImageTagsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise describeImageTagsAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result describeImages(array $args = [])
 * @phpstan-method \Aws\Result describeImages(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     imageIds?: list<array{imageDigest?: string, imageTag?: string, ...}>,
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise describeImagesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise describeImagesAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     imageIds?: list<array{imageDigest?: string, imageTag?: string, ...}>,
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result describePremiumRepositories(array $args = [])
 * @phpstan-method \Aws\Result describePremiumRepositories(array{registryId?: string, repositoryNames?: list<string>, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise describePremiumRepositoriesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise describePremiumRepositoriesAsync(array{registryId?: string, repositoryNames?: list<string>, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result describeRegistries(array $args = [])
 * @phpstan-method \Aws\Result describeRegistries(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise describeRegistriesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise describeRegistriesAsync(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result describeRepositories(array $args = [])
 * @phpstan-method \Aws\Result describeRepositories(array{registryId?: string, repositoryNames?: list<string>, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise describeRepositoriesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise describeRepositoriesAsync(array{registryId?: string, repositoryNames?: list<string>, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result disassociateRepositories(array $args = [])
 * @phpstan-method \Aws\Result disassociateRepositories(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     associatedRepositoryName?: string,
 *     associatedRepositoryType?: 'FREE'|'PREMIUM',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise disassociateRepositoriesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise disassociateRepositoriesAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     associatedRepositoryName?: string,
 *     associatedRepositoryType?: 'FREE'|'PREMIUM',
 *     ...,
 * } $args = [])
 * @method \Aws\Result getAuthorizationToken(array $args = [])
 * @phpstan-method \Aws\Result getAuthorizationToken(array{...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAuthorizationTokenAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAuthorizationTokenAsync(array{...} $args = [])
 * @method \Aws\Result getDownloadUrlForPublisherReport(array $args = [])
 * @phpstan-method \Aws\Result getDownloadUrlForPublisherReport(array{reportId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getDownloadUrlForPublisherReportAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getDownloadUrlForPublisherReportAsync(array{reportId?: string, ...} $args = [])
 * @method \Aws\Result getPremiumRepositoryCatalogData(array $args = [])
 * @phpstan-method \Aws\Result getPremiumRepositoryCatalogData(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getPremiumRepositoryCatalogDataAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getPremiumRepositoryCatalogDataAsync(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \Aws\Result getPremiumRepositoryPolicy(array $args = [])
 * @phpstan-method \Aws\Result getPremiumRepositoryPolicy(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getPremiumRepositoryPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getPremiumRepositoryPolicyAsync(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \Aws\Result getRegistryCatalogData(array $args = [])
 * @phpstan-method \Aws\Result getRegistryCatalogData(array{...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getRegistryCatalogDataAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getRegistryCatalogDataAsync(array{...} $args = [])
 * @method \Aws\Result getRepositoryCatalogData(array $args = [])
 * @phpstan-method \Aws\Result getRepositoryCatalogData(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getRepositoryCatalogDataAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getRepositoryCatalogDataAsync(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \Aws\Result getRepositoryPolicy(array $args = [])
 * @phpstan-method \Aws\Result getRepositoryPolicy(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getRepositoryPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getRepositoryPolicyAsync(array{registryId?: string, repositoryName?: string, ...} $args = [])
 * @method \Aws\Result initiateLayerUpload(array $args = [])
 * @phpstan-method \Aws\Result initiateLayerUpload(array{registryId?: string, repositoryName?: string, repositoryType?: 'FREE'|'PREMIUM', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise initiateLayerUploadAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise initiateLayerUploadAsync(array{registryId?: string, repositoryName?: string, repositoryType?: 'FREE'|'PREMIUM', ...} $args = [])
 * @method \Aws\Result listPublisherReports(array $args = [])
 * @phpstan-method \Aws\Result listPublisherReports(array{
 *     reportType?: 'SUMMARY'|'TRENDS',
 *     granularity?: 'MONTHLY'|'WEEKLY',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listPublisherReportsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPublisherReportsAsync(array{
 *     reportType?: 'SUMMARY'|'TRENDS',
 *     granularity?: 'MONTHLY'|'WEEKLY',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listTagsForResource(array $args = [])
 * @phpstan-method \Aws\Result listTagsForResource(array{resourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array{resourceArn?: string, ...} $args = [])
 * @method \Aws\Result putImage(array $args = [])
 * @phpstan-method \Aws\Result putImage(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     imageManifest?: string,
 *     imageManifestMediaType?: string,
 *     imageTag?: string,
 *     imageDigest?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putImageAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putImageAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     imageManifest?: string,
 *     imageManifestMediaType?: string,
 *     imageTag?: string,
 *     imageDigest?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result putPremiumRepositoryCatalogData(array $args = [])
 * @phpstan-method \Aws\Result putPremiumRepositoryCatalogData(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     catalogData?: array{
 *         description?: string,
 *         architectures?: list<string>,
 *         operatingSystems?: list<string>,
 *         logoImageBlob?: string|resource|\Psr\Http\Message\StreamInterface,
 *         aboutText?: string,
 *         usageText?: string,
 *         categories?: list<'AI_ML'|'APPLICATION_RUNTIMES'|'BASE_IMAGES'|'CI_CD_TOOLS'|'DATABASES'|'KUBERNETES_EXTENSIONS'|'MONITORING'|'NETWORKING'|'SECURITY'|'STREAMING'|'WEB_SERVERS'>,
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putPremiumRepositoryCatalogDataAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putPremiumRepositoryCatalogDataAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     catalogData?: array{
 *         description?: string,
 *         architectures?: list<string>,
 *         operatingSystems?: list<string>,
 *         logoImageBlob?: string|resource|\Psr\Http\Message\StreamInterface,
 *         aboutText?: string,
 *         usageText?: string,
 *         categories?: list<'AI_ML'|'APPLICATION_RUNTIMES'|'BASE_IMAGES'|'CI_CD_TOOLS'|'DATABASES'|'KUBERNETES_EXTENSIONS'|'MONITORING'|'NETWORKING'|'SECURITY'|'STREAMING'|'WEB_SERVERS'>,
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result putPremiumRepositoryProducts(array $args = [])
 * @phpstan-method \Aws\Result putPremiumRepositoryProducts(array{registryId?: string, repositoryName?: string, marketplaceProducts?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise putPremiumRepositoryProductsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putPremiumRepositoryProductsAsync(array{registryId?: string, repositoryName?: string, marketplaceProducts?: list<string>, ...} $args = [])
 * @method \Aws\Result putRegistryCatalogData(array $args = [])
 * @phpstan-method \Aws\Result putRegistryCatalogData(array{
 *     displayName?: string,
 *     description?: string,
 *     logoImageBlob?: string|resource|\Psr\Http\Message\StreamInterface,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putRegistryCatalogDataAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putRegistryCatalogDataAsync(array{
 *     displayName?: string,
 *     description?: string,
 *     logoImageBlob?: string|resource|\Psr\Http\Message\StreamInterface,
 *     ...,
 * } $args = [])
 * @method \Aws\Result putRepositoryCatalogData(array $args = [])
 * @phpstan-method \Aws\Result putRepositoryCatalogData(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     catalogData?: array{
 *         description?: string,
 *         architectures?: list<string>,
 *         operatingSystems?: list<string>,
 *         logoImageBlob?: string|resource|\Psr\Http\Message\StreamInterface,
 *         aboutText?: string,
 *         usageText?: string,
 *         categories?: list<'AI_ML'|'APPLICATION_RUNTIMES'|'BASE_IMAGES'|'CI_CD_TOOLS'|'DATABASES'|'KUBERNETES_EXTENSIONS'|'MONITORING'|'NETWORKING'|'SECURITY'|'STREAMING'|'WEB_SERVERS'>,
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putRepositoryCatalogDataAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putRepositoryCatalogDataAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     catalogData?: array{
 *         description?: string,
 *         architectures?: list<string>,
 *         operatingSystems?: list<string>,
 *         logoImageBlob?: string|resource|\Psr\Http\Message\StreamInterface,
 *         aboutText?: string,
 *         usageText?: string,
 *         categories?: list<'AI_ML'|'APPLICATION_RUNTIMES'|'BASE_IMAGES'|'CI_CD_TOOLS'|'DATABASES'|'KUBERNETES_EXTENSIONS'|'MONITORING'|'NETWORKING'|'SECURITY'|'STREAMING'|'WEB_SERVERS'>,
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result setImageStatus(array $args = [])
 * @phpstan-method \Aws\Result setImageStatus(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     imageId?: array{imageDigest?: string, imageTag?: string, ...},
 *     status?: 'ACTIVE'|'DEPRECATED',
 *     deprecationPeriodDays?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise setImageStatusAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise setImageStatusAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     imageId?: array{imageDigest?: string, imageTag?: string, ...},
 *     status?: 'ACTIVE'|'DEPRECATED',
 *     deprecationPeriodDays?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result setPremiumRepositoryPolicy(array $args = [])
 * @phpstan-method \Aws\Result setPremiumRepositoryPolicy(array{registryId?: string, repositoryName?: string, policyText?: string, force?: bool, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise setPremiumRepositoryPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise setPremiumRepositoryPolicyAsync(array{registryId?: string, repositoryName?: string, policyText?: string, force?: bool, ...} $args = [])
 * @method \Aws\Result setRepositoryPolicy(array $args = [])
 * @phpstan-method \Aws\Result setRepositoryPolicy(array{registryId?: string, repositoryName?: string, policyText?: string, force?: bool, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise setRepositoryPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise setRepositoryPolicyAsync(array{registryId?: string, repositoryName?: string, policyText?: string, force?: bool, ...} $args = [])
 * @method \Aws\Result setRepositoryState(array $args = [])
 * @phpstan-method \Aws\Result setRepositoryState(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     state?: 'AVAILABLE'|'DRAFT'|'HIDDEN',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise setRepositoryStateAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise setRepositoryStateAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     state?: 'AVAILABLE'|'DRAFT'|'HIDDEN',
 *     ...,
 * } $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{resourceArn?: string, tags?: list<array{Key?: string, Value?: string, ...}>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{resourceArn?: string, tags?: list<array{Key?: string, Value?: string, ...}>, ...} $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \Aws\Result uploadLayerPart(array $args = [])
 * @phpstan-method \Aws\Result uploadLayerPart(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     uploadId?: string,
 *     partFirstByte?: int,
 *     partLastByte?: int,
 *     layerPartBlob?: string|resource|\Psr\Http\Message\StreamInterface,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise uploadLayerPartAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise uploadLayerPartAsync(array{
 *     registryId?: string,
 *     repositoryName?: string,
 *     repositoryType?: 'FREE'|'PREMIUM',
 *     uploadId?: string,
 *     partFirstByte?: int,
 *     partLastByte?: int,
 *     layerPartBlob?: string|resource|\Psr\Http\Message\StreamInterface,
 *     ...,
 * } $args = [])
 */
class ECRPublicClient extends AwsClient {}
