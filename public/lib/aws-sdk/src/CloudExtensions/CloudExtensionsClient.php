<?php
namespace Aws\CloudExtensions;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS Cloud Extensions** service.
 * @method \Aws\Result createProfile(array $args = [])
 * @phpstan-method \Aws\Result createProfile(array{
 *     clientToken?: string,
 *     name?: string,
 *     description?: string,
 *     extensionDefaults?: array{executionRole?: string, interfaceDefaults?: array{http?: array, ...}, ...},
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createProfileAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createProfileAsync(array{
 *     clientToken?: string,
 *     name?: string,
 *     description?: string,
 *     extensionDefaults?: array{executionRole?: string, interfaceDefaults?: array{http?: array, ...}, ...},
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createProfileEntry(array $args = [])
 * @phpstan-method \Aws\Result createProfileEntry(array{
 *     profileIdentifier?: string,
 *     clientToken?: string,
 *     extensionIdentifier?: string,
 *     name?: string,
 *     description?: string,
 *     interfaces?: array<string, array{http?: array, ...}>,
 *     executionRole?: string,
 *     versionPolicy?: array{updateStrategy?: 'AUTOMATIC'|'MANUAL', versionSelector?: string, ...},
 *     settings?: array,
 *     approve?: list<string>,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createProfileEntryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createProfileEntryAsync(array{
 *     profileIdentifier?: string,
 *     clientToken?: string,
 *     extensionIdentifier?: string,
 *     name?: string,
 *     description?: string,
 *     interfaces?: array<string, array{http?: array, ...}>,
 *     executionRole?: string,
 *     versionPolicy?: array{updateStrategy?: 'AUTOMATIC'|'MANUAL', versionSelector?: string, ...},
 *     settings?: array,
 *     approve?: list<string>,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteProfile(array $args = [])
 * @phpstan-method \Aws\Result deleteProfile(array{identifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteProfileAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteProfileAsync(array{identifier?: string, ...} $args = [])
 * @method \Aws\Result deleteProfileEntry(array $args = [])
 * @phpstan-method \Aws\Result deleteProfileEntry(array{identifier?: string, profileIdentifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteProfileEntryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteProfileEntryAsync(array{identifier?: string, profileIdentifier?: string, ...} $args = [])
 * @method \Aws\Result getExtension(array $args = [])
 * @phpstan-method \Aws\Result getExtension(array{identifier?: string, extensionVersion?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getExtensionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getExtensionAsync(array{identifier?: string, extensionVersion?: string, ...} $args = [])
 * @method \Aws\Result getProfile(array $args = [])
 * @phpstan-method \Aws\Result getProfile(array{identifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getProfileAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getProfileAsync(array{identifier?: string, ...} $args = [])
 * @method \Aws\Result getProfileEntry(array $args = [])
 * @phpstan-method \Aws\Result getProfileEntry(array{identifier?: string, profileIdentifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getProfileEntryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getProfileEntryAsync(array{identifier?: string, profileIdentifier?: string, ...} $args = [])
 * @method \Aws\Result listExtensionVersions(array $args = [])
 * @phpstan-method \Aws\Result listExtensionVersions(array{identifier?: string, versionSelector?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listExtensionVersionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listExtensionVersionsAsync(array{identifier?: string, versionSelector?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listExtensions(array $args = [])
 * @phpstan-method \Aws\Result listExtensions(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listExtensionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listExtensionsAsync(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listProfileEntries(array $args = [])
 * @phpstan-method \Aws\Result listProfileEntries(array{profileIdentifier?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listProfileEntriesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listProfileEntriesAsync(array{profileIdentifier?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listProfiles(array $args = [])
 * @phpstan-method \Aws\Result listProfiles(array{name?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listProfilesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listProfilesAsync(array{name?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listTagsForResource(array $args = [])
 * @phpstan-method \Aws\Result listTagsForResource(array{resourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array{resourceArn?: string, ...} $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{resourceArn?: string, tags?: array<string, string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{resourceArn?: string, tags?: array<string, string>, ...} $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \Aws\Result updateProfile(array $args = [])
 * @phpstan-method \Aws\Result updateProfile(array{
 *     identifier?: string,
 *     name?: string,
 *     description?: string,
 *     extensionDefaults?: array{executionRole?: string, interfaceDefaults?: array{http?: array, ...}, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateProfileAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateProfileAsync(array{
 *     identifier?: string,
 *     name?: string,
 *     description?: string,
 *     extensionDefaults?: array{executionRole?: string, interfaceDefaults?: array{http?: array, ...}, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateProfileEntry(array $args = [])
 * @phpstan-method \Aws\Result updateProfileEntry(array{
 *     identifier?: string,
 *     profileIdentifier?: string,
 *     name?: string,
 *     description?: string,
 *     interfaces?: array<string, array{http?: array, ...}>,
 *     executionRole?: string,
 *     versionPolicy?: array{updateStrategy?: 'AUTOMATIC'|'MANUAL', versionSelector?: string, ...},
 *     settings?: array,
 *     approve?: list<string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateProfileEntryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateProfileEntryAsync(array{
 *     identifier?: string,
 *     profileIdentifier?: string,
 *     name?: string,
 *     description?: string,
 *     interfaces?: array<string, array{http?: array, ...}>,
 *     executionRole?: string,
 *     versionPolicy?: array{updateStrategy?: 'AUTOMATIC'|'MANUAL', versionSelector?: string, ...},
 *     settings?: array,
 *     approve?: list<string>,
 *     ...,
 * } $args = [])
 */
class CloudExtensionsClient extends AwsClient {}
