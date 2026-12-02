<?php
namespace Aws\AppConfigCloudExtension;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS AppConfig Cloud Extension** service.
 * @method \Aws\Result getConfiguration(array $args = [])
 * @phpstan-method \Aws\Result getConfiguration(array{application?: string, environment?: string, configuration?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getConfigurationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getConfigurationAsync(array{application?: string, environment?: string, configuration?: string, ...} $args = [])
 * @method \Aws\Result getFlag(array $args = [])
 * @phpstan-method \Aws\Result getFlag(array{
 *     application?: string,
 *     environment?: string,
 *     configuration?: string,
 *     flag?: string,
 *     context?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getFlagAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getFlagAsync(array{
 *     application?: string,
 *     environment?: string,
 *     configuration?: string,
 *     flag?: string,
 *     context?: array<string, string>,
 *     ...,
 * } $args = [])
 */
class AppConfigCloudExtensionClient extends AwsClient {}
