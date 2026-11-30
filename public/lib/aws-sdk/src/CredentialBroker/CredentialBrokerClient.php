<?php
namespace Aws\CredentialBroker;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS IAM CredentialBroker** service.
 * @method \Aws\Result completeOAuthSessionBinding(array $args = [])
 * @phpstan-method \Aws\Result completeOAuthSessionBinding(array{sessionUri?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise completeOAuthSessionBindingAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise completeOAuthSessionBindingAsync(array{sessionUri?: string, ...} $args = [])
 * @method \Aws\Result getApiKey(array $args = [])
 * @phpstan-method \Aws\Result getApiKey(array{credentialProviderArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getApiKeyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getApiKeyAsync(array{credentialProviderArn?: string, ...} $args = [])
 * @method \Aws\Result getOAuthToken(array $args = [])
 * @phpstan-method \Aws\Result getOAuthToken(array{
 *     credentialProviderArn?: string,
 *     grantType?: 'AUTHORIZATION_CODE'|'CLIENT_CREDENTIALS'|'JWT_AUTHORIZATION_GRANT'|'TOKEN_EXCHANGE',
 *     scopes?: list<string>,
 *     resources?: list<string>,
 *     audiences?: list<string>,
 *     customParameters?: array<string, string>,
 *     forceAuthentication?: bool,
 *     sessionUri?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getOAuthTokenAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getOAuthTokenAsync(array{
 *     credentialProviderArn?: string,
 *     grantType?: 'AUTHORIZATION_CODE'|'CLIENT_CREDENTIALS'|'JWT_AUTHORIZATION_GRANT'|'TOKEN_EXCHANGE',
 *     scopes?: list<string>,
 *     resources?: list<string>,
 *     audiences?: list<string>,
 *     customParameters?: array<string, string>,
 *     forceAuthentication?: bool,
 *     sessionUri?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result startOAuthSession(array $args = [])
 * @phpstan-method \Aws\Result startOAuthSession(array{
 *     credentialProviderArn?: string,
 *     scopes?: list<string>,
 *     sessionBindingUrl?: string,
 *     resources?: list<string>,
 *     audiences?: list<string>,
 *     customParameters?: array<string, string>,
 *     customState?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startOAuthSessionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startOAuthSessionAsync(array{
 *     credentialProviderArn?: string,
 *     scopes?: list<string>,
 *     sessionBindingUrl?: string,
 *     resources?: list<string>,
 *     audiences?: list<string>,
 *     customParameters?: array<string, string>,
 *     customState?: string,
 *     ...,
 * } $args = [])
 */
class CredentialBrokerClient extends AwsClient {}
