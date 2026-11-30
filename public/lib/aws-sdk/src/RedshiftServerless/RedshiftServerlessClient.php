<?php
namespace Aws\RedshiftServerless;

use Aws\AwsClient;

/**
 * This client is used to interact with the **Redshift Serverless** service.
 * @method \Aws\Result convertRecoveryPointToSnapshot(array $args = [])
 * @phpstan-method \Aws\Result convertRecoveryPointToSnapshot(array{
 *     recoveryPointId?: string,
 *     snapshotName?: string,
 *     retentionPeriod?: int,
 *     tags?: list<array{key?: string, value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise convertRecoveryPointToSnapshotAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise convertRecoveryPointToSnapshotAsync(array{
 *     recoveryPointId?: string,
 *     snapshotName?: string,
 *     retentionPeriod?: int,
 *     tags?: list<array{key?: string, value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createCustomDomainAssociation(array $args = [])
 * @phpstan-method \Aws\Result createCustomDomainAssociation(array{workgroupName?: string, customDomainName?: string, customDomainCertificateArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise createCustomDomainAssociationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createCustomDomainAssociationAsync(array{workgroupName?: string, customDomainName?: string, customDomainCertificateArn?: string, ...} $args = [])
 * @method \Aws\Result createEndpointAccess(array $args = [])
 * @phpstan-method \Aws\Result createEndpointAccess(array{
 *     endpointName?: string,
 *     subnetIds?: list<string>,
 *     workgroupName?: string,
 *     vpcSecurityGroupIds?: list<string>,
 *     ownerAccount?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createEndpointAccessAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createEndpointAccessAsync(array{
 *     endpointName?: string,
 *     subnetIds?: list<string>,
 *     workgroupName?: string,
 *     vpcSecurityGroupIds?: list<string>,
 *     ownerAccount?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createNamespace(array $args = [])
 * @phpstan-method \Aws\Result createNamespace(array{
 *     namespaceName?: string,
 *     adminUsername?: string,
 *     adminUserPassword?: string,
 *     dbName?: string,
 *     kmsKeyId?: string,
 *     defaultIamRoleArn?: string,
 *     iamRoles?: list<string>,
 *     logExports?: list<'connectionlog'|'useractivitylog'|'userlog'>,
 *     tags?: list<array{key?: string, value?: string, ...}>,
 *     manageAdminPassword?: bool,
 *     adminPasswordSecretKmsKeyId?: string,
 *     redshiftIdcApplicationArn?: string,
 *     identityConfiguration?: array{
 *         identityFederation?: array{mode?: 'DEFAULT'|'FEDERATED'|'FEDERATED_WITH_GROUPS', inherited?: bool, ...},
 *         systemRolesFederation?: array{roles?: list<string>, inherited?: bool, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createNamespaceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createNamespaceAsync(array{
 *     namespaceName?: string,
 *     adminUsername?: string,
 *     adminUserPassword?: string,
 *     dbName?: string,
 *     kmsKeyId?: string,
 *     defaultIamRoleArn?: string,
 *     iamRoles?: list<string>,
 *     logExports?: list<'connectionlog'|'useractivitylog'|'userlog'>,
 *     tags?: list<array{key?: string, value?: string, ...}>,
 *     manageAdminPassword?: bool,
 *     adminPasswordSecretKmsKeyId?: string,
 *     redshiftIdcApplicationArn?: string,
 *     identityConfiguration?: array{
 *         identityFederation?: array{mode?: 'DEFAULT'|'FEDERATED'|'FEDERATED_WITH_GROUPS', inherited?: bool, ...},
 *         systemRolesFederation?: array{roles?: list<string>, inherited?: bool, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result createReservation(array $args = [])
 * @phpstan-method \Aws\Result createReservation(array{capacity?: int, offeringId?: string, clientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise createReservationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createReservationAsync(array{capacity?: int, offeringId?: string, clientToken?: string, ...} $args = [])
 * @method \Aws\Result createScheduledAction(array $args = [])
 * @phpstan-method \Aws\Result createScheduledAction(array{
 *     scheduledActionName?: string,
 *     targetAction?: array{
 *         createSnapshot?: array{namespaceName?: string, snapshotNamePrefix?: string, retentionPeriod?: int, tags?: list<array>, ...},
 *         ...,
 *     },
 *     schedule?: array{at?: int|string|\DateTimeInterface, cron?: string, ...},
 *     roleArn?: string,
 *     namespaceName?: string,
 *     enabled?: bool,
 *     scheduledActionDescription?: string,
 *     startTime?: int|string|\DateTimeInterface,
 *     endTime?: int|string|\DateTimeInterface,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createScheduledActionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createScheduledActionAsync(array{
 *     scheduledActionName?: string,
 *     targetAction?: array{
 *         createSnapshot?: array{namespaceName?: string, snapshotNamePrefix?: string, retentionPeriod?: int, tags?: list<array>, ...},
 *         ...,
 *     },
 *     schedule?: array{at?: int|string|\DateTimeInterface, cron?: string, ...},
 *     roleArn?: string,
 *     namespaceName?: string,
 *     enabled?: bool,
 *     scheduledActionDescription?: string,
 *     startTime?: int|string|\DateTimeInterface,
 *     endTime?: int|string|\DateTimeInterface,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createSnapshot(array $args = [])
 * @phpstan-method \Aws\Result createSnapshot(array{
 *     namespaceName?: string,
 *     snapshotName?: string,
 *     retentionPeriod?: int,
 *     tags?: list<array{key?: string, value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createSnapshotAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createSnapshotAsync(array{
 *     namespaceName?: string,
 *     snapshotName?: string,
 *     retentionPeriod?: int,
 *     tags?: list<array{key?: string, value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createSnapshotCopyConfiguration(array $args = [])
 * @phpstan-method \Aws\Result createSnapshotCopyConfiguration(array{
 *     namespaceName?: string,
 *     destinationRegion?: string,
 *     snapshotRetentionPeriod?: int,
 *     destinationKmsKeyId?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createSnapshotCopyConfigurationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createSnapshotCopyConfigurationAsync(array{
 *     namespaceName?: string,
 *     destinationRegion?: string,
 *     snapshotRetentionPeriod?: int,
 *     destinationKmsKeyId?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createUsageLimit(array $args = [])
 * @phpstan-method \Aws\Result createUsageLimit(array{
 *     resourceArn?: string,
 *     usageType?: 'cross-region-datasharing'|'serverless-compute',
 *     amount?: int,
 *     period?: 'daily'|'monthly'|'weekly',
 *     breachAction?: 'deactivate'|'emit-metric'|'log',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createUsageLimitAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createUsageLimitAsync(array{
 *     resourceArn?: string,
 *     usageType?: 'cross-region-datasharing'|'serverless-compute',
 *     amount?: int,
 *     period?: 'daily'|'monthly'|'weekly',
 *     breachAction?: 'deactivate'|'emit-metric'|'log',
 *     ...,
 * } $args = [])
 * @method \Aws\Result createWorkgroup(array $args = [])
 * @phpstan-method \Aws\Result createWorkgroup(array{
 *     workgroupName?: string,
 *     namespaceName?: string,
 *     baseCapacity?: int,
 *     enhancedVpcRouting?: bool,
 *     configParameters?: list<array{parameterKey?: string, parameterValue?: string, ...}>,
 *     securityGroupIds?: list<string>,
 *     subnetIds?: list<string>,
 *     publiclyAccessible?: bool,
 *     tags?: list<array{key?: string, value?: string, ...}>,
 *     port?: int,
 *     maxCapacity?: int,
 *     pricePerformanceTarget?: array{status?: 'DISABLED'|'ENABLED', level?: int, ...},
 *     ipAddressType?: string,
 *     trackName?: string,
 *     extraComputeForAutomaticOptimization?: bool,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createWorkgroupAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createWorkgroupAsync(array{
 *     workgroupName?: string,
 *     namespaceName?: string,
 *     baseCapacity?: int,
 *     enhancedVpcRouting?: bool,
 *     configParameters?: list<array{parameterKey?: string, parameterValue?: string, ...}>,
 *     securityGroupIds?: list<string>,
 *     subnetIds?: list<string>,
 *     publiclyAccessible?: bool,
 *     tags?: list<array{key?: string, value?: string, ...}>,
 *     port?: int,
 *     maxCapacity?: int,
 *     pricePerformanceTarget?: array{status?: 'DISABLED'|'ENABLED', level?: int, ...},
 *     ipAddressType?: string,
 *     trackName?: string,
 *     extraComputeForAutomaticOptimization?: bool,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteCustomDomainAssociation(array $args = [])
 * @phpstan-method \Aws\Result deleteCustomDomainAssociation(array{workgroupName?: string, customDomainName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteCustomDomainAssociationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteCustomDomainAssociationAsync(array{workgroupName?: string, customDomainName?: string, ...} $args = [])
 * @method \Aws\Result deleteEndpointAccess(array $args = [])
 * @phpstan-method \Aws\Result deleteEndpointAccess(array{endpointName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteEndpointAccessAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteEndpointAccessAsync(array{endpointName?: string, ...} $args = [])
 * @method \Aws\Result deleteNamespace(array $args = [])
 * @phpstan-method \Aws\Result deleteNamespace(array{namespaceName?: string, finalSnapshotName?: string, finalSnapshotRetentionPeriod?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteNamespaceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteNamespaceAsync(array{namespaceName?: string, finalSnapshotName?: string, finalSnapshotRetentionPeriod?: int, ...} $args = [])
 * @method \Aws\Result deleteResourcePolicy(array $args = [])
 * @phpstan-method \Aws\Result deleteResourcePolicy(array{resourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteResourcePolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteResourcePolicyAsync(array{resourceArn?: string, ...} $args = [])
 * @method \Aws\Result deleteScheduledAction(array $args = [])
 * @phpstan-method \Aws\Result deleteScheduledAction(array{scheduledActionName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteScheduledActionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteScheduledActionAsync(array{scheduledActionName?: string, ...} $args = [])
 * @method \Aws\Result deleteSnapshot(array $args = [])
 * @phpstan-method \Aws\Result deleteSnapshot(array{snapshotName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteSnapshotAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteSnapshotAsync(array{snapshotName?: string, ...} $args = [])
 * @method \Aws\Result deleteSnapshotCopyConfiguration(array $args = [])
 * @phpstan-method \Aws\Result deleteSnapshotCopyConfiguration(array{snapshotCopyConfigurationId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteSnapshotCopyConfigurationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteSnapshotCopyConfigurationAsync(array{snapshotCopyConfigurationId?: string, ...} $args = [])
 * @method \Aws\Result deleteUsageLimit(array $args = [])
 * @phpstan-method \Aws\Result deleteUsageLimit(array{usageLimitId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteUsageLimitAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteUsageLimitAsync(array{usageLimitId?: string, ...} $args = [])
 * @method \Aws\Result deleteWorkgroup(array $args = [])
 * @phpstan-method \Aws\Result deleteWorkgroup(array{workgroupName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteWorkgroupAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteWorkgroupAsync(array{workgroupName?: string, ...} $args = [])
 * @method \Aws\Result getDbCredentials(array $args = [])
 * @phpstan-method \Aws\Result getDbCredentials(array{dbName?: string, durationSeconds?: int, workgroupName?: string, customDomainName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getDbCredentialsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getDbCredentialsAsync(array{dbName?: string, durationSeconds?: int, workgroupName?: string, customDomainName?: string, ...} $args = [])
 * @method \Aws\Result getCustomDomainAssociation(array $args = [])
 * @phpstan-method \Aws\Result getCustomDomainAssociation(array{customDomainName?: string, workgroupName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCustomDomainAssociationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCustomDomainAssociationAsync(array{customDomainName?: string, workgroupName?: string, ...} $args = [])
 * @method \Aws\Result getEndpointAccess(array $args = [])
 * @phpstan-method \Aws\Result getEndpointAccess(array{endpointName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getEndpointAccessAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getEndpointAccessAsync(array{endpointName?: string, ...} $args = [])
 * @method \Aws\Result getIdentityCenterAuthToken(array $args = [])
 * @phpstan-method \Aws\Result getIdentityCenterAuthToken(array{workgroupNames?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getIdentityCenterAuthTokenAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getIdentityCenterAuthTokenAsync(array{workgroupNames?: list<string>, ...} $args = [])
 * @method \Aws\Result getNamespace(array $args = [])
 * @phpstan-method \Aws\Result getNamespace(array{namespaceName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getNamespaceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getNamespaceAsync(array{namespaceName?: string, ...} $args = [])
 * @method \Aws\Result getRecoveryPoint(array $args = [])
 * @phpstan-method \Aws\Result getRecoveryPoint(array{recoveryPointId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getRecoveryPointAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getRecoveryPointAsync(array{recoveryPointId?: string, ...} $args = [])
 * @method \Aws\Result getReservation(array $args = [])
 * @phpstan-method \Aws\Result getReservation(array{reservationId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getReservationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getReservationAsync(array{reservationId?: string, ...} $args = [])
 * @method \Aws\Result getReservationOffering(array $args = [])
 * @phpstan-method \Aws\Result getReservationOffering(array{offeringId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getReservationOfferingAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getReservationOfferingAsync(array{offeringId?: string, ...} $args = [])
 * @method \Aws\Result getResourcePolicy(array $args = [])
 * @phpstan-method \Aws\Result getResourcePolicy(array{resourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getResourcePolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getResourcePolicyAsync(array{resourceArn?: string, ...} $args = [])
 * @method \Aws\Result getScheduledAction(array $args = [])
 * @phpstan-method \Aws\Result getScheduledAction(array{scheduledActionName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getScheduledActionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getScheduledActionAsync(array{scheduledActionName?: string, ...} $args = [])
 * @method \Aws\Result getSnapshot(array $args = [])
 * @phpstan-method \Aws\Result getSnapshot(array{snapshotName?: string, ownerAccount?: string, snapshotArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getSnapshotAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getSnapshotAsync(array{snapshotName?: string, ownerAccount?: string, snapshotArn?: string, ...} $args = [])
 * @method \Aws\Result getTableRestoreStatus(array $args = [])
 * @phpstan-method \Aws\Result getTableRestoreStatus(array{tableRestoreRequestId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getTableRestoreStatusAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getTableRestoreStatusAsync(array{tableRestoreRequestId?: string, ...} $args = [])
 * @method \Aws\Result getTrack(array $args = [])
 * @phpstan-method \Aws\Result getTrack(array{trackName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getTrackAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getTrackAsync(array{trackName?: string, ...} $args = [])
 * @method \Aws\Result getUsageLimit(array $args = [])
 * @phpstan-method \Aws\Result getUsageLimit(array{usageLimitId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getUsageLimitAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getUsageLimitAsync(array{usageLimitId?: string, ...} $args = [])
 * @method \Aws\Result getWorkgroup(array $args = [])
 * @phpstan-method \Aws\Result getWorkgroup(array{workgroupName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getWorkgroupAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getWorkgroupAsync(array{workgroupName?: string, ...} $args = [])
 * @method \Aws\Result listCustomDomainAssociations(array $args = [])
 * @phpstan-method \Aws\Result listCustomDomainAssociations(array{
 *     nextToken?: string,
 *     maxResults?: int,
 *     customDomainName?: string,
 *     customDomainCertificateArn?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listCustomDomainAssociationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCustomDomainAssociationsAsync(array{
 *     nextToken?: string,
 *     maxResults?: int,
 *     customDomainName?: string,
 *     customDomainCertificateArn?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listEndpointAccess(array $args = [])
 * @phpstan-method \Aws\Result listEndpointAccess(array{
 *     nextToken?: string,
 *     maxResults?: int,
 *     workgroupName?: string,
 *     vpcId?: string,
 *     ownerAccount?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listEndpointAccessAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listEndpointAccessAsync(array{
 *     nextToken?: string,
 *     maxResults?: int,
 *     workgroupName?: string,
 *     vpcId?: string,
 *     ownerAccount?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listManagedWorkgroups(array $args = [])
 * @phpstan-method \Aws\Result listManagedWorkgroups(array{sourceArn?: string, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listManagedWorkgroupsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listManagedWorkgroupsAsync(array{sourceArn?: string, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result listNamespaces(array $args = [])
 * @phpstan-method \Aws\Result listNamespaces(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listNamespacesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listNamespacesAsync(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result listRecoveryPoints(array $args = [])
 * @phpstan-method \Aws\Result listRecoveryPoints(array{
 *     nextToken?: string,
 *     maxResults?: int,
 *     startTime?: int|string|\DateTimeInterface,
 *     endTime?: int|string|\DateTimeInterface,
 *     namespaceName?: string,
 *     namespaceArn?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listRecoveryPointsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listRecoveryPointsAsync(array{
 *     nextToken?: string,
 *     maxResults?: int,
 *     startTime?: int|string|\DateTimeInterface,
 *     endTime?: int|string|\DateTimeInterface,
 *     namespaceName?: string,
 *     namespaceArn?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listReservationOfferings(array $args = [])
 * @phpstan-method \Aws\Result listReservationOfferings(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listReservationOfferingsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listReservationOfferingsAsync(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result listReservations(array $args = [])
 * @phpstan-method \Aws\Result listReservations(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listReservationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listReservationsAsync(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result listScheduledActions(array $args = [])
 * @phpstan-method \Aws\Result listScheduledActions(array{nextToken?: string, maxResults?: int, namespaceName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listScheduledActionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listScheduledActionsAsync(array{nextToken?: string, maxResults?: int, namespaceName?: string, ...} $args = [])
 * @method \Aws\Result listSnapshotCopyConfigurations(array $args = [])
 * @phpstan-method \Aws\Result listSnapshotCopyConfigurations(array{namespaceName?: string, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listSnapshotCopyConfigurationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listSnapshotCopyConfigurationsAsync(array{namespaceName?: string, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result listSnapshots(array $args = [])
 * @phpstan-method \Aws\Result listSnapshots(array{
 *     nextToken?: string,
 *     maxResults?: int,
 *     namespaceName?: string,
 *     namespaceArn?: string,
 *     ownerAccount?: string,
 *     startTime?: int|string|\DateTimeInterface,
 *     endTime?: int|string|\DateTimeInterface,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listSnapshotsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listSnapshotsAsync(array{
 *     nextToken?: string,
 *     maxResults?: int,
 *     namespaceName?: string,
 *     namespaceArn?: string,
 *     ownerAccount?: string,
 *     startTime?: int|string|\DateTimeInterface,
 *     endTime?: int|string|\DateTimeInterface,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listTableRestoreStatus(array $args = [])
 * @phpstan-method \Aws\Result listTableRestoreStatus(array{nextToken?: string, maxResults?: int, namespaceName?: string, workgroupName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTableRestoreStatusAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTableRestoreStatusAsync(array{nextToken?: string, maxResults?: int, namespaceName?: string, workgroupName?: string, ...} $args = [])
 * @method \Aws\Result listTagsForResource(array $args = [])
 * @phpstan-method \Aws\Result listTagsForResource(array{resourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array{resourceArn?: string, ...} $args = [])
 * @method \Aws\Result listTracks(array $args = [])
 * @phpstan-method \Aws\Result listTracks(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTracksAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTracksAsync(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result listUsageLimits(array $args = [])
 * @phpstan-method \Aws\Result listUsageLimits(array{
 *     resourceArn?: string,
 *     usageType?: 'cross-region-datasharing'|'serverless-compute',
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listUsageLimitsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listUsageLimitsAsync(array{
 *     resourceArn?: string,
 *     usageType?: 'cross-region-datasharing'|'serverless-compute',
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listWorkgroups(array $args = [])
 * @phpstan-method \Aws\Result listWorkgroups(array{nextToken?: string, maxResults?: int, ownerAccount?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listWorkgroupsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listWorkgroupsAsync(array{nextToken?: string, maxResults?: int, ownerAccount?: string, ...} $args = [])
 * @method \Aws\Result putResourcePolicy(array $args = [])
 * @phpstan-method \Aws\Result putResourcePolicy(array{resourceArn?: string, policy?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise putResourcePolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putResourcePolicyAsync(array{resourceArn?: string, policy?: string, ...} $args = [])
 * @method \Aws\Result restoreFromRecoveryPoint(array $args = [])
 * @phpstan-method \Aws\Result restoreFromRecoveryPoint(array{
 *     recoveryPointId?: string,
 *     namespaceName?: string,
 *     workgroupName?: string,
 *     maintainIntegration?: bool,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise restoreFromRecoveryPointAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise restoreFromRecoveryPointAsync(array{
 *     recoveryPointId?: string,
 *     namespaceName?: string,
 *     workgroupName?: string,
 *     maintainIntegration?: bool,
 *     ...,
 * } $args = [])
 * @method \Aws\Result restoreFromSnapshot(array $args = [])
 * @phpstan-method \Aws\Result restoreFromSnapshot(array{
 *     namespaceName?: string,
 *     workgroupName?: string,
 *     snapshotName?: string,
 *     snapshotArn?: string,
 *     ownerAccount?: string,
 *     manageAdminPassword?: bool,
 *     adminPasswordSecretKmsKeyId?: string,
 *     maintainIntegration?: bool,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise restoreFromSnapshotAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise restoreFromSnapshotAsync(array{
 *     namespaceName?: string,
 *     workgroupName?: string,
 *     snapshotName?: string,
 *     snapshotArn?: string,
 *     ownerAccount?: string,
 *     manageAdminPassword?: bool,
 *     adminPasswordSecretKmsKeyId?: string,
 *     maintainIntegration?: bool,
 *     ...,
 * } $args = [])
 * @method \Aws\Result restoreTableFromRecoveryPoint(array $args = [])
 * @phpstan-method \Aws\Result restoreTableFromRecoveryPoint(array{
 *     namespaceName?: string,
 *     workgroupName?: string,
 *     recoveryPointId?: string,
 *     sourceDatabaseName?: string,
 *     sourceSchemaName?: string,
 *     sourceTableName?: string,
 *     targetDatabaseName?: string,
 *     targetSchemaName?: string,
 *     newTableName?: string,
 *     activateCaseSensitiveIdentifier?: bool,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise restoreTableFromRecoveryPointAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise restoreTableFromRecoveryPointAsync(array{
 *     namespaceName?: string,
 *     workgroupName?: string,
 *     recoveryPointId?: string,
 *     sourceDatabaseName?: string,
 *     sourceSchemaName?: string,
 *     sourceTableName?: string,
 *     targetDatabaseName?: string,
 *     targetSchemaName?: string,
 *     newTableName?: string,
 *     activateCaseSensitiveIdentifier?: bool,
 *     ...,
 * } $args = [])
 * @method \Aws\Result restoreTableFromSnapshot(array $args = [])
 * @phpstan-method \Aws\Result restoreTableFromSnapshot(array{
 *     namespaceName?: string,
 *     workgroupName?: string,
 *     snapshotName?: string,
 *     sourceDatabaseName?: string,
 *     sourceSchemaName?: string,
 *     sourceTableName?: string,
 *     targetDatabaseName?: string,
 *     targetSchemaName?: string,
 *     newTableName?: string,
 *     activateCaseSensitiveIdentifier?: bool,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise restoreTableFromSnapshotAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise restoreTableFromSnapshotAsync(array{
 *     namespaceName?: string,
 *     workgroupName?: string,
 *     snapshotName?: string,
 *     sourceDatabaseName?: string,
 *     sourceSchemaName?: string,
 *     sourceTableName?: string,
 *     targetDatabaseName?: string,
 *     targetSchemaName?: string,
 *     newTableName?: string,
 *     activateCaseSensitiveIdentifier?: bool,
 *     ...,
 * } $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{resourceArn?: string, tags?: list<array{key?: string, value?: string, ...}>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{resourceArn?: string, tags?: list<array{key?: string, value?: string, ...}>, ...} $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \Aws\Result updateCustomDomainAssociation(array $args = [])
 * @phpstan-method \Aws\Result updateCustomDomainAssociation(array{workgroupName?: string, customDomainName?: string, customDomainCertificateArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise updateCustomDomainAssociationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateCustomDomainAssociationAsync(array{workgroupName?: string, customDomainName?: string, customDomainCertificateArn?: string, ...} $args = [])
 * @method \Aws\Result updateEndpointAccess(array $args = [])
 * @phpstan-method \Aws\Result updateEndpointAccess(array{endpointName?: string, vpcSecurityGroupIds?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise updateEndpointAccessAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateEndpointAccessAsync(array{endpointName?: string, vpcSecurityGroupIds?: list<string>, ...} $args = [])
 * @method \Aws\Result updateLakehouseConfiguration(array $args = [])
 * @phpstan-method \Aws\Result updateLakehouseConfiguration(array{
 *     namespaceName?: string,
 *     lakehouseRegistration?: 'Deregister'|'Register',
 *     catalogName?: string,
 *     lakehouseIdcRegistration?: 'Associate'|'Disassociate',
 *     lakehouseIdcApplicationArn?: string,
 *     dryRun?: bool,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateLakehouseConfigurationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateLakehouseConfigurationAsync(array{
 *     namespaceName?: string,
 *     lakehouseRegistration?: 'Deregister'|'Register',
 *     catalogName?: string,
 *     lakehouseIdcRegistration?: 'Associate'|'Disassociate',
 *     lakehouseIdcApplicationArn?: string,
 *     dryRun?: bool,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateNamespace(array $args = [])
 * @phpstan-method \Aws\Result updateNamespace(array{
 *     namespaceName?: string,
 *     adminUserPassword?: string,
 *     adminUsername?: string,
 *     kmsKeyId?: string,
 *     defaultIamRoleArn?: string,
 *     iamRoles?: list<string>,
 *     logExports?: list<'connectionlog'|'useractivitylog'|'userlog'>,
 *     manageAdminPassword?: bool,
 *     adminPasswordSecretKmsKeyId?: string,
 *     logDestinationType?: 'cloudwatch'|'s3table',
 *     s3TableAction?: 'Disable'|'Enable',
 *     s3TableNames?: list<string>,
 *     s3TableKmsKeyId?: string,
 *     s3TableGranularity?: 'account'|'namespace',
 *     identityConfiguration?: array{
 *         identityFederation?: array{mode?: 'DEFAULT'|'FEDERATED'|'FEDERATED_WITH_GROUPS', inherited?: bool, ...},
 *         systemRolesFederation?: array{roles?: list<string>, inherited?: bool, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateNamespaceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateNamespaceAsync(array{
 *     namespaceName?: string,
 *     adminUserPassword?: string,
 *     adminUsername?: string,
 *     kmsKeyId?: string,
 *     defaultIamRoleArn?: string,
 *     iamRoles?: list<string>,
 *     logExports?: list<'connectionlog'|'useractivitylog'|'userlog'>,
 *     manageAdminPassword?: bool,
 *     adminPasswordSecretKmsKeyId?: string,
 *     logDestinationType?: 'cloudwatch'|'s3table',
 *     s3TableAction?: 'Disable'|'Enable',
 *     s3TableNames?: list<string>,
 *     s3TableKmsKeyId?: string,
 *     s3TableGranularity?: 'account'|'namespace',
 *     identityConfiguration?: array{
 *         identityFederation?: array{mode?: 'DEFAULT'|'FEDERATED'|'FEDERATED_WITH_GROUPS', inherited?: bool, ...},
 *         systemRolesFederation?: array{roles?: list<string>, inherited?: bool, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateScheduledAction(array $args = [])
 * @phpstan-method \Aws\Result updateScheduledAction(array{
 *     scheduledActionName?: string,
 *     targetAction?: array{
 *         createSnapshot?: array{namespaceName?: string, snapshotNamePrefix?: string, retentionPeriod?: int, tags?: list<array>, ...},
 *         ...,
 *     },
 *     schedule?: array{at?: int|string|\DateTimeInterface, cron?: string, ...},
 *     roleArn?: string,
 *     enabled?: bool,
 *     scheduledActionDescription?: string,
 *     startTime?: int|string|\DateTimeInterface,
 *     endTime?: int|string|\DateTimeInterface,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateScheduledActionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateScheduledActionAsync(array{
 *     scheduledActionName?: string,
 *     targetAction?: array{
 *         createSnapshot?: array{namespaceName?: string, snapshotNamePrefix?: string, retentionPeriod?: int, tags?: list<array>, ...},
 *         ...,
 *     },
 *     schedule?: array{at?: int|string|\DateTimeInterface, cron?: string, ...},
 *     roleArn?: string,
 *     enabled?: bool,
 *     scheduledActionDescription?: string,
 *     startTime?: int|string|\DateTimeInterface,
 *     endTime?: int|string|\DateTimeInterface,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateSnapshot(array $args = [])
 * @phpstan-method \Aws\Result updateSnapshot(array{snapshotName?: string, retentionPeriod?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise updateSnapshotAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateSnapshotAsync(array{snapshotName?: string, retentionPeriod?: int, ...} $args = [])
 * @method \Aws\Result updateSnapshotCopyConfiguration(array $args = [])
 * @phpstan-method \Aws\Result updateSnapshotCopyConfiguration(array{snapshotCopyConfigurationId?: string, snapshotRetentionPeriod?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise updateSnapshotCopyConfigurationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateSnapshotCopyConfigurationAsync(array{snapshotCopyConfigurationId?: string, snapshotRetentionPeriod?: int, ...} $args = [])
 * @method \Aws\Result updateUsageLimit(array $args = [])
 * @phpstan-method \Aws\Result updateUsageLimit(array{usageLimitId?: string, amount?: int, breachAction?: 'deactivate'|'emit-metric'|'log', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise updateUsageLimitAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateUsageLimitAsync(array{usageLimitId?: string, amount?: int, breachAction?: 'deactivate'|'emit-metric'|'log', ...} $args = [])
 * @method \Aws\Result updateWorkgroup(array $args = [])
 * @phpstan-method \Aws\Result updateWorkgroup(array{
 *     workgroupName?: string,
 *     baseCapacity?: int,
 *     enhancedVpcRouting?: bool,
 *     configParameters?: list<array{parameterKey?: string, parameterValue?: string, ...}>,
 *     publiclyAccessible?: bool,
 *     subnetIds?: list<string>,
 *     securityGroupIds?: list<string>,
 *     port?: int,
 *     maxCapacity?: int,
 *     ipAddressType?: string,
 *     pricePerformanceTarget?: array{status?: 'DISABLED'|'ENABLED', level?: int, ...},
 *     trackName?: string,
 *     extraComputeForAutomaticOptimization?: bool,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateWorkgroupAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateWorkgroupAsync(array{
 *     workgroupName?: string,
 *     baseCapacity?: int,
 *     enhancedVpcRouting?: bool,
 *     configParameters?: list<array{parameterKey?: string, parameterValue?: string, ...}>,
 *     publiclyAccessible?: bool,
 *     subnetIds?: list<string>,
 *     securityGroupIds?: list<string>,
 *     port?: int,
 *     maxCapacity?: int,
 *     ipAddressType?: string,
 *     pricePerformanceTarget?: array{status?: 'DISABLED'|'ENABLED', level?: int, ...},
 *     trackName?: string,
 *     extraComputeForAutomaticOptimization?: bool,
 *     ...,
 * } $args = [])
 */
class RedshiftServerlessClient extends AwsClient {}
