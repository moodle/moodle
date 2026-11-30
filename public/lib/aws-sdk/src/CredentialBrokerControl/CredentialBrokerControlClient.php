<?php
namespace Aws\CredentialBrokerControl;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS IAM CredentialBroker Control** service.
 * @method \Aws\Result createCredentialProvider(array $args = [])
 * @phpstan-method \Aws\Result createCredentialProvider(array{
 *     credentialProviderPoolIdentifier?: string,
 *     name?: string,
 *     clientToken?: string,
 *     providerConfigurationInput?: array{
 *         oauthConfiguration?: array{
 *             allowedGrantTypes?: list<'AUTHORIZATION_CODE'|'CLIENT_CREDENTIALS'|'JWT_AUTHORIZATION_GRANT'|'TOKEN_EXCHANGE'>,
 *             vendorConfigurationInput?: array,
 *             allowedSessionBindingUrls?: list<string>,
 *             providerEncryptionConfiguration?: array,
 *             ...,
 *         },
 *         apiKeyConfiguration?: array{apiKeySecretInput?: array, ...},
 *         ...,
 *     },
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createCredentialProviderAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createCredentialProviderAsync(array{
 *     credentialProviderPoolIdentifier?: string,
 *     name?: string,
 *     clientToken?: string,
 *     providerConfigurationInput?: array{
 *         oauthConfiguration?: array{
 *             allowedGrantTypes?: list<'AUTHORIZATION_CODE'|'CLIENT_CREDENTIALS'|'JWT_AUTHORIZATION_GRANT'|'TOKEN_EXCHANGE'>,
 *             vendorConfigurationInput?: array,
 *             allowedSessionBindingUrls?: list<string>,
 *             providerEncryptionConfiguration?: array,
 *             ...,
 *         },
 *         apiKeyConfiguration?: array{apiKeySecretInput?: array, ...},
 *         ...,
 *     },
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createCredentialProviderPool(array $args = [])
 * @phpstan-method \Aws\Result createCredentialProviderPool(array{
 *     name?: string,
 *     clientToken?: string,
 *     encryptionConfiguration?: array{customerManaged?: array{kmsKeyIdentifier?: string, ...}, serviceManaged?: array, ...},
 *     identityCenterConfiguration?: array{idcInstanceArn?: string, ...},
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createCredentialProviderPoolAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createCredentialProviderPoolAsync(array{
 *     name?: string,
 *     clientToken?: string,
 *     encryptionConfiguration?: array{customerManaged?: array{kmsKeyIdentifier?: string, ...}, serviceManaged?: array, ...},
 *     identityCenterConfiguration?: array{idcInstanceArn?: string, ...},
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteCredentialProvider(array $args = [])
 * @phpstan-method \Aws\Result deleteCredentialProvider(array{credentialProviderPoolIdentifier?: string, credentialProviderIdentifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteCredentialProviderAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteCredentialProviderAsync(array{credentialProviderPoolIdentifier?: string, credentialProviderIdentifier?: string, ...} $args = [])
 * @method \Aws\Result deleteCredentialProviderPool(array $args = [])
 * @phpstan-method \Aws\Result deleteCredentialProviderPool(array{credentialProviderPoolIdentifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteCredentialProviderPoolAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteCredentialProviderPoolAsync(array{credentialProviderPoolIdentifier?: string, ...} $args = [])
 * @method \Aws\Result getCredentialProvider(array $args = [])
 * @phpstan-method \Aws\Result getCredentialProvider(array{credentialProviderPoolIdentifier?: string, credentialProviderIdentifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCredentialProviderAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCredentialProviderAsync(array{credentialProviderPoolIdentifier?: string, credentialProviderIdentifier?: string, ...} $args = [])
 * @method \Aws\Result getCredentialProviderPool(array $args = [])
 * @phpstan-method \Aws\Result getCredentialProviderPool(array{credentialProviderPoolIdentifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCredentialProviderPoolAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCredentialProviderPoolAsync(array{credentialProviderPoolIdentifier?: string, ...} $args = [])
 * @method \Aws\Result listCredentialProviderPools(array $args = [])
 * @phpstan-method \Aws\Result listCredentialProviderPools(array{nameContains?: string, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listCredentialProviderPoolsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCredentialProviderPoolsAsync(array{nameContains?: string, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result listCredentialProviders(array $args = [])
 * @phpstan-method \Aws\Result listCredentialProviders(array{
 *     credentialProviderPoolIdentifier?: string,
 *     nameContains?: string,
 *     providerTypes?: list<'API_KEY'|'OAUTH'>,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listCredentialProvidersAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCredentialProvidersAsync(array{
 *     credentialProviderPoolIdentifier?: string,
 *     nameContains?: string,
 *     providerTypes?: list<'API_KEY'|'OAUTH'>,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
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
 * @method \Aws\Result updateCredentialProvider(array $args = [])
 * @phpstan-method \Aws\Result updateCredentialProvider(array{
 *     credentialProviderPoolIdentifier?: string,
 *     credentialProviderIdentifier?: string,
 *     name?: string,
 *     providerConfigurationInput?: array{
 *         oauthConfiguration?: array{
 *             allowedGrantTypes?: list<'AUTHORIZATION_CODE'|'CLIENT_CREDENTIALS'|'JWT_AUTHORIZATION_GRANT'|'TOKEN_EXCHANGE'>,
 *             vendorConfigurationInput?: array,
 *             allowedSessionBindingUrls?: list<string>,
 *             providerEncryptionConfiguration?: array,
 *             ...,
 *         },
 *         apiKeyConfiguration?: array{apiKeySecretInput?: array, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateCredentialProviderAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateCredentialProviderAsync(array{
 *     credentialProviderPoolIdentifier?: string,
 *     credentialProviderIdentifier?: string,
 *     name?: string,
 *     providerConfigurationInput?: array{
 *         oauthConfiguration?: array{
 *             allowedGrantTypes?: list<'AUTHORIZATION_CODE'|'CLIENT_CREDENTIALS'|'JWT_AUTHORIZATION_GRANT'|'TOKEN_EXCHANGE'>,
 *             vendorConfigurationInput?: array,
 *             allowedSessionBindingUrls?: list<string>,
 *             providerEncryptionConfiguration?: array,
 *             ...,
 *         },
 *         apiKeyConfiguration?: array{apiKeySecretInput?: array, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateCredentialProviderPool(array $args = [])
 * @phpstan-method \Aws\Result updateCredentialProviderPool(array{
 *     credentialProviderPoolIdentifier?: string,
 *     name?: string,
 *     encryptionConfiguration?: array{customerManaged?: array{kmsKeyIdentifier?: string, ...}, serviceManaged?: array, ...},
 *     identityCenterUpdate?: array{associate?: array{idcInstanceArn?: string, ...}, disassociate?: array, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateCredentialProviderPoolAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateCredentialProviderPoolAsync(array{
 *     credentialProviderPoolIdentifier?: string,
 *     name?: string,
 *     encryptionConfiguration?: array{customerManaged?: array{kmsKeyIdentifier?: string, ...}, serviceManaged?: array, ...},
 *     identityCenterUpdate?: array{associate?: array{idcInstanceArn?: string, ...}, disassociate?: array, ...},
 *     ...,
 * } $args = [])
 */
class CredentialBrokerControlClient extends AwsClient {}
