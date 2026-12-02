<?php
namespace Aws\BackupExternal;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS Backup External** service.
 * @method \Aws\Result associateDisk(array $args = [])
 * @phpstan-method \Aws\Result associateDisk(array{ApplianceArn?: string, NodeArn?: string, DiskIdentifier?: string, DiskType?: 'DATA'|'METADATA', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise associateDiskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise associateDiskAsync(array{ApplianceArn?: string, NodeArn?: string, DiskIdentifier?: string, DiskType?: 'DATA'|'METADATA', ...} $args = [])
 * @method \Aws\Result createAppliance(array $args = [])
 * @phpstan-method \Aws\Result createAppliance(array{
 *     ApplianceName?: string,
 *     EnvironmentType?: 'EC2'|'VMWARE',
 *     ApplianceIamRoleArn?: string,
 *     NodeFaultTolerance?: int,
 *     NetworkConfiguration?: array{
 *         SubnetGateway?: string,
 *         SubnetMask?: string,
 *         DnsServers?: list<string>,
 *         NtpServers?: list<string>,
 *         DomainName?: string,
 *         SearchDomains?: list<string>,
 *         ...,
 *     },
 *     ClientToken?: string,
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createApplianceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createApplianceAsync(array{
 *     ApplianceName?: string,
 *     EnvironmentType?: 'EC2'|'VMWARE',
 *     ApplianceIamRoleArn?: string,
 *     NodeFaultTolerance?: int,
 *     NetworkConfiguration?: array{
 *         SubnetGateway?: string,
 *         SubnetMask?: string,
 *         DnsServers?: list<string>,
 *         NtpServers?: list<string>,
 *         DomainName?: string,
 *         SearchDomains?: list<string>,
 *         ...,
 *     },
 *     ClientToken?: string,
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createResourceProvider(array $args = [])
 * @phpstan-method \Aws\Result createResourceProvider(array{
 *     ApplianceArn?: string,
 *     ClientToken?: string,
 *     Name?: string,
 *     ProviderConfiguration?: array{
 *         MssqlServer?: array{Endpoint?: string, ...},
 *         NasShare?: array{SharePath?: string, Protocol?: 'NFS_3'|'NFS_4_1'|'SMB', ...},
 *         OracledbServer?: array{Endpoint?: string, ...},
 *         OracledbCluster?: array{AlternativeEndpoint?: string, Endpoint?: string, ...},
 *         ServerHost?: array{Endpoint?: string, ...},
 *         VmwareEsxi?: array{
 *             Endpoint?: string,
 *             MaxConcurrentStreamsPerDatastore?: int,
 *             MinFreeDatastoreSpaceForBackupPercentage?: float,
 *             MinFreeDatastoreSpaceForBackupGB?: float,
 *             ...,
 *         },
 *         VmwareVcenter?: array{
 *             Endpoint?: string,
 *             MaxConcurrentStreamsPerDatastore?: int,
 *             MinFreeDatastoreSpaceForBackupPercentage?: float,
 *             MinFreeDatastoreSpaceForBackupGB?: float,
 *             MaxConcurrentVmBackups?: int,
 *             ...,
 *         },
 *         ...,
 *     },
 *     ProviderType?: 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_CLUSTER'|'ORACLEDB_SERVER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER',
 *     SecretConfigurationArn?: string,
 *     Tags?: array<string, string>,
 *     TargetConfiguration?: array{
 *         MssqlDatabase?: array{
 *             FullBackupAfterDays?: int,
 *             FullBackupAfterScheduleExpression?: string,
 *             BackupStreamCount?: int,
 *             IsCopyOnlyFull?: bool,
 *             LogBackupFrequencyInMinutes?: int,
 *             ...,
 *         },
 *         NasFilesystem?: array{AllowUnencryptedDataTransfer?: bool, ...},
 *         OracledbDatabase?: array{
 *             FullBackupAfterDays?: int,
 *             FullBackupAfterScheduleExpression?: string,
 *             BackupChannelCount?: int,
 *             BackupNodeHostName?: string,
 *             LogBackupFrequencyInMinutes?: int,
 *             LogRetentionOnHostInHours?: int,
 *             ...,
 *         },
 *         ServerFilesystem?: array{
 *             BackupConsistency?: 'CRASH_CONSISTENT'|'CRASH_CONSISTENT_FALLBACK_TO_NON_CONSISTENT'|'NON_CONSISTENT',
 *             PostBackupScript?: array,
 *             PreBackupScript?: array,
 *             ...,
 *         },
 *         VmwareVm?: array{
 *             BackupConsistency?: 'APP_CONSISTENT'|'APP_CONSISTENT_FALLBACK_TO_CRASH_CONSISTENT'|'CRASH_CONSISTENT',
 *             ...,
 *         },
 *         ...,
 *     },
 *     TargetTagsOnCreate?: array<string, string>,
 *     TargetTagKeysToSync?: list<string>,
 *     AutoDeleteNotFoundTargetsAfterDays?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createResourceProviderAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createResourceProviderAsync(array{
 *     ApplianceArn?: string,
 *     ClientToken?: string,
 *     Name?: string,
 *     ProviderConfiguration?: array{
 *         MssqlServer?: array{Endpoint?: string, ...},
 *         NasShare?: array{SharePath?: string, Protocol?: 'NFS_3'|'NFS_4_1'|'SMB', ...},
 *         OracledbServer?: array{Endpoint?: string, ...},
 *         OracledbCluster?: array{AlternativeEndpoint?: string, Endpoint?: string, ...},
 *         ServerHost?: array{Endpoint?: string, ...},
 *         VmwareEsxi?: array{
 *             Endpoint?: string,
 *             MaxConcurrentStreamsPerDatastore?: int,
 *             MinFreeDatastoreSpaceForBackupPercentage?: float,
 *             MinFreeDatastoreSpaceForBackupGB?: float,
 *             ...,
 *         },
 *         VmwareVcenter?: array{
 *             Endpoint?: string,
 *             MaxConcurrentStreamsPerDatastore?: int,
 *             MinFreeDatastoreSpaceForBackupPercentage?: float,
 *             MinFreeDatastoreSpaceForBackupGB?: float,
 *             MaxConcurrentVmBackups?: int,
 *             ...,
 *         },
 *         ...,
 *     },
 *     ProviderType?: 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_CLUSTER'|'ORACLEDB_SERVER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER',
 *     SecretConfigurationArn?: string,
 *     Tags?: array<string, string>,
 *     TargetConfiguration?: array{
 *         MssqlDatabase?: array{
 *             FullBackupAfterDays?: int,
 *             FullBackupAfterScheduleExpression?: string,
 *             BackupStreamCount?: int,
 *             IsCopyOnlyFull?: bool,
 *             LogBackupFrequencyInMinutes?: int,
 *             ...,
 *         },
 *         NasFilesystem?: array{AllowUnencryptedDataTransfer?: bool, ...},
 *         OracledbDatabase?: array{
 *             FullBackupAfterDays?: int,
 *             FullBackupAfterScheduleExpression?: string,
 *             BackupChannelCount?: int,
 *             BackupNodeHostName?: string,
 *             LogBackupFrequencyInMinutes?: int,
 *             LogRetentionOnHostInHours?: int,
 *             ...,
 *         },
 *         ServerFilesystem?: array{
 *             BackupConsistency?: 'CRASH_CONSISTENT'|'CRASH_CONSISTENT_FALLBACK_TO_NON_CONSISTENT'|'NON_CONSISTENT',
 *             PostBackupScript?: array,
 *             PreBackupScript?: array,
 *             ...,
 *         },
 *         VmwareVm?: array{
 *             BackupConsistency?: 'APP_CONSISTENT'|'APP_CONSISTENT_FALLBACK_TO_CRASH_CONSISTENT'|'CRASH_CONSISTENT',
 *             ...,
 *         },
 *         ...,
 *     },
 *     TargetTagsOnCreate?: array<string, string>,
 *     TargetTagKeysToSync?: list<string>,
 *     AutoDeleteNotFoundTargetsAfterDays?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteAppliance(array $args = [])
 * @phpstan-method \Aws\Result deleteAppliance(array{ApplianceArn?: string, Force?: bool, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteApplianceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteApplianceAsync(array{ApplianceArn?: string, Force?: bool, ...} $args = [])
 * @method \Aws\Result deleteNode(array $args = [])
 * @phpstan-method \Aws\Result deleteNode(array{ApplianceArn?: string, NodeArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteNodeAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteNodeAsync(array{ApplianceArn?: string, NodeArn?: string, ...} $args = [])
 * @method \Aws\Result deleteResourceProvider(array $args = [])
 * @phpstan-method \Aws\Result deleteResourceProvider(array{Arn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteResourceProviderAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteResourceProviderAsync(array{Arn?: string, ...} $args = [])
 * @method \Aws\Result deleteResourceTarget(array $args = [])
 * @phpstan-method \Aws\Result deleteResourceTarget(array{Arn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteResourceTargetAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteResourceTargetAsync(array{Arn?: string, ...} $args = [])
 * @method \Aws\Result getActivationCredentials(array $args = [])
 * @phpstan-method \Aws\Result getActivationCredentials(array{ApplianceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getActivationCredentialsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getActivationCredentialsAsync(array{ApplianceArn?: string, ...} $args = [])
 * @method \Aws\Result getAgentDownload(array $args = [])
 * @phpstan-method \Aws\Result getAgentDownload(array{
 *     ApplianceArn?: string,
 *     Platform?: 'LINUX_DEB'|'LINUX_RPM'|'LINUX_SCRIPT'|'LINUX_SUSE_RPM'|'WINDOWS',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getAgentDownloadAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAgentDownloadAsync(array{
 *     ApplianceArn?: string,
 *     Platform?: 'LINUX_DEB'|'LINUX_RPM'|'LINUX_SCRIPT'|'LINUX_SUSE_RPM'|'WINDOWS',
 *     ...,
 * } $args = [])
 * @method \Aws\Result getAgentUpgradeSettings(array $args = [])
 * @phpstan-method \Aws\Result getAgentUpgradeSettings(array{ApplianceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAgentUpgradeSettingsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAgentUpgradeSettingsAsync(array{ApplianceArn?: string, ...} $args = [])
 * @method \Aws\Result getAppliance(array $args = [])
 * @phpstan-method \Aws\Result getAppliance(array{ApplianceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getApplianceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getApplianceAsync(array{ApplianceArn?: string, ...} $args = [])
 * @method \Aws\Result getApplianceSizingRecommendation(array $args = [])
 * @phpstan-method \Aws\Result getApplianceSizingRecommendation(array{
 *     Workloads?: list<array{
 *         InitialSizeTiB?: float,
 *         ChangeRatePercent?: float,
 *         AnnualGrowthRatePercent?: float,
 *         CompletionWindowMinutes?: int,
 *         EnableCopyToCloud?: bool,
 *         BackupConfiguration?: array,
 *         ...,
 *     }>,
 *     ProjectionYears?: int,
 *     NodeFaultTolerance?: int,
 *     NodeType?: 'EC2'|'VMWARE',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getApplianceSizingRecommendationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getApplianceSizingRecommendationAsync(array{
 *     Workloads?: list<array{
 *         InitialSizeTiB?: float,
 *         ChangeRatePercent?: float,
 *         AnnualGrowthRatePercent?: float,
 *         CompletionWindowMinutes?: int,
 *         EnableCopyToCloud?: bool,
 *         BackupConfiguration?: array,
 *         ...,
 *     }>,
 *     ProjectionYears?: int,
 *     NodeFaultTolerance?: int,
 *     NodeType?: 'EC2'|'VMWARE',
 *     ...,
 * } $args = [])
 * @method \Aws\Result getNode(array $args = [])
 * @phpstan-method \Aws\Result getNode(array{ApplianceArn?: string, NodeArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getNodeAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getNodeAsync(array{ApplianceArn?: string, NodeArn?: string, ...} $args = [])
 * @method \Aws\Result getResourceProvider(array $args = [])
 * @phpstan-method \Aws\Result getResourceProvider(array{Arn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getResourceProviderAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getResourceProviderAsync(array{Arn?: string, ...} $args = [])
 * @method \Aws\Result getResourceTarget(array $args = [])
 * @phpstan-method \Aws\Result getResourceTarget(array{Arn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getResourceTargetAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getResourceTargetAsync(array{Arn?: string, ...} $args = [])
 * @method \Aws\Result listAppliances(array $args = [])
 * @phpstan-method \Aws\Result listAppliances(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listAppliancesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAppliancesAsync(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listDisks(array $args = [])
 * @phpstan-method \Aws\Result listDisks(array{ApplianceArn?: string, NodeArn?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listDisksAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listDisksAsync(array{ApplianceArn?: string, NodeArn?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listNodes(array $args = [])
 * @phpstan-method \Aws\Result listNodes(array{ApplianceArn?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listNodesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listNodesAsync(array{ApplianceArn?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listResourceProviders(array $args = [])
 * @phpstan-method \Aws\Result listResourceProviders(array{
 *     ApplianceArn?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     ResourceProviderType?: 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_CLUSTER'|'ORACLEDB_SERVER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listResourceProvidersAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listResourceProvidersAsync(array{
 *     ApplianceArn?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     ResourceProviderType?: 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_CLUSTER'|'ORACLEDB_SERVER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER',
 *     ...,
 * } $args = [])
 * @method \Aws\Result listResourceTargets(array $args = [])
 * @phpstan-method \Aws\Result listResourceTargets(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     ResourceProviderArn?: string,
 *     ResourceTargetType?: 'MSSQL_DATABASE'|'NAS_FILESYSTEM'|'ORACLEDB_DATABASE'|'SERVER_FILESYSTEM'|'VMWARE_VM',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listResourceTargetsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listResourceTargetsAsync(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     ResourceProviderArn?: string,
 *     ResourceTargetType?: 'MSSQL_DATABASE'|'NAS_FILESYSTEM'|'ORACLEDB_DATABASE'|'SERVER_FILESYSTEM'|'VMWARE_VM',
 *     ...,
 * } $args = [])
 * @method \Aws\Result listTags(array $args = [])
 * @phpstan-method \Aws\Result listTags(array{ResourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsAsync(array{ResourceArn?: string, ...} $args = [])
 * @method \Aws\Result putAgentUpgradeSettings(array $args = [])
 * @phpstan-method \Aws\Result putAgentUpgradeSettings(array{ApplianceArn?: string, EnableAutoUpgrade?: bool, StartHourUtc?: int, EndHourUtc?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise putAgentUpgradeSettingsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putAgentUpgradeSettingsAsync(array{ApplianceArn?: string, EnableAutoUpgrade?: bool, StartHourUtc?: int, EndHourUtc?: int, ...} $args = [])
 * @method \Aws\Result startResourceProviderAgentUpgrade(array $args = [])
 * @phpstan-method \Aws\Result startResourceProviderAgentUpgrade(array{Arn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise startResourceProviderAgentUpgradeAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startResourceProviderAgentUpgradeAsync(array{Arn?: string, ...} $args = [])
 * @method \Aws\Result startResourceProviderMigration(array $args = [])
 * @phpstan-method \Aws\Result startResourceProviderMigration(array{Arn?: string, DestinationApplianceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise startResourceProviderMigrationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startResourceProviderMigrationAsync(array{Arn?: string, DestinationApplianceArn?: string, ...} $args = [])
 * @method \Aws\Result startResourceProviderSync(array $args = [])
 * @phpstan-method \Aws\Result startResourceProviderSync(array{Arn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise startResourceProviderSyncAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startResourceProviderSyncAsync(array{Arn?: string, ...} $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{ResourceArn?: string, Tags?: array<string, string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{ResourceArn?: string, Tags?: array<string, string>, ...} $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{ResourceArn?: string, TagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{ResourceArn?: string, TagKeys?: list<string>, ...} $args = [])
 * @method \Aws\Result updateAppliance(array $args = [])
 * @phpstan-method \Aws\Result updateAppliance(array{
 *     ApplianceArn?: string,
 *     ApplianceName?: string,
 *     ApplianceIamRoleArn?: string,
 *     NodeFaultTolerance?: int,
 *     NetworkConfiguration?: array{
 *         DomainName?: string,
 *         SearchDomains?: list<string>,
 *         DnsServers?: list<string>,
 *         NtpServers?: list<string>,
 *         ...,
 *     },
 *     ApplianceOperationMode?: 'PAUSED'|'RUNNING',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateApplianceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateApplianceAsync(array{
 *     ApplianceArn?: string,
 *     ApplianceName?: string,
 *     ApplianceIamRoleArn?: string,
 *     NodeFaultTolerance?: int,
 *     NetworkConfiguration?: array{
 *         DomainName?: string,
 *         SearchDomains?: list<string>,
 *         DnsServers?: list<string>,
 *         NtpServers?: list<string>,
 *         ...,
 *     },
 *     ApplianceOperationMode?: 'PAUSED'|'RUNNING',
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateResourceProvider(array $args = [])
 * @phpstan-method \Aws\Result updateResourceProvider(array{
 *     Arn?: string,
 *     Name?: string,
 *     ProviderConfiguration?: array{
 *         MssqlServer?: array{Endpoint?: string, ...},
 *         NasShare?: array{SharePath?: string, Protocol?: 'NFS_3'|'NFS_4_1'|'SMB', ...},
 *         OracledbServer?: array{Endpoint?: string, ...},
 *         OracledbCluster?: array{AlternativeEndpoint?: string, Endpoint?: string, ...},
 *         ServerHost?: array{Endpoint?: string, ...},
 *         VmwareEsxi?: array{
 *             Endpoint?: string,
 *             MaxConcurrentStreamsPerDatastore?: int,
 *             MinFreeDatastoreSpaceForBackupPercentage?: float,
 *             MinFreeDatastoreSpaceForBackupGB?: float,
 *             ...,
 *         },
 *         VmwareVcenter?: array{
 *             Endpoint?: string,
 *             MaxConcurrentStreamsPerDatastore?: int,
 *             MinFreeDatastoreSpaceForBackupPercentage?: float,
 *             MinFreeDatastoreSpaceForBackupGB?: float,
 *             MaxConcurrentVmBackups?: int,
 *             ...,
 *         },
 *         ...,
 *     },
 *     SecretConfigurationArn?: string,
 *     TargetConfiguration?: array{
 *         MssqlDatabase?: array{
 *             FullBackupAfterDays?: int,
 *             FullBackupAfterScheduleExpression?: string,
 *             BackupStreamCount?: int,
 *             IsCopyOnlyFull?: bool,
 *             LogBackupFrequencyInMinutes?: int,
 *             ...,
 *         },
 *         NasFilesystem?: array{AllowUnencryptedDataTransfer?: bool, ...},
 *         OracledbDatabase?: array{
 *             FullBackupAfterDays?: int,
 *             FullBackupAfterScheduleExpression?: string,
 *             BackupChannelCount?: int,
 *             BackupNodeHostName?: string,
 *             LogBackupFrequencyInMinutes?: int,
 *             LogRetentionOnHostInHours?: int,
 *             ...,
 *         },
 *         ServerFilesystem?: array{
 *             BackupConsistency?: 'CRASH_CONSISTENT'|'CRASH_CONSISTENT_FALLBACK_TO_NON_CONSISTENT'|'NON_CONSISTENT',
 *             PostBackupScript?: array,
 *             PreBackupScript?: array,
 *             ...,
 *         },
 *         VmwareVm?: array{
 *             BackupConsistency?: 'APP_CONSISTENT'|'APP_CONSISTENT_FALLBACK_TO_CRASH_CONSISTENT'|'CRASH_CONSISTENT',
 *             ...,
 *         },
 *         ...,
 *     },
 *     TargetTagsOnCreate?: array<string, string>,
 *     TargetTagKeysToSync?: list<string>,
 *     AutoDeleteNotFoundTargetsAfterDays?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateResourceProviderAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateResourceProviderAsync(array{
 *     Arn?: string,
 *     Name?: string,
 *     ProviderConfiguration?: array{
 *         MssqlServer?: array{Endpoint?: string, ...},
 *         NasShare?: array{SharePath?: string, Protocol?: 'NFS_3'|'NFS_4_1'|'SMB', ...},
 *         OracledbServer?: array{Endpoint?: string, ...},
 *         OracledbCluster?: array{AlternativeEndpoint?: string, Endpoint?: string, ...},
 *         ServerHost?: array{Endpoint?: string, ...},
 *         VmwareEsxi?: array{
 *             Endpoint?: string,
 *             MaxConcurrentStreamsPerDatastore?: int,
 *             MinFreeDatastoreSpaceForBackupPercentage?: float,
 *             MinFreeDatastoreSpaceForBackupGB?: float,
 *             ...,
 *         },
 *         VmwareVcenter?: array{
 *             Endpoint?: string,
 *             MaxConcurrentStreamsPerDatastore?: int,
 *             MinFreeDatastoreSpaceForBackupPercentage?: float,
 *             MinFreeDatastoreSpaceForBackupGB?: float,
 *             MaxConcurrentVmBackups?: int,
 *             ...,
 *         },
 *         ...,
 *     },
 *     SecretConfigurationArn?: string,
 *     TargetConfiguration?: array{
 *         MssqlDatabase?: array{
 *             FullBackupAfterDays?: int,
 *             FullBackupAfterScheduleExpression?: string,
 *             BackupStreamCount?: int,
 *             IsCopyOnlyFull?: bool,
 *             LogBackupFrequencyInMinutes?: int,
 *             ...,
 *         },
 *         NasFilesystem?: array{AllowUnencryptedDataTransfer?: bool, ...},
 *         OracledbDatabase?: array{
 *             FullBackupAfterDays?: int,
 *             FullBackupAfterScheduleExpression?: string,
 *             BackupChannelCount?: int,
 *             BackupNodeHostName?: string,
 *             LogBackupFrequencyInMinutes?: int,
 *             LogRetentionOnHostInHours?: int,
 *             ...,
 *         },
 *         ServerFilesystem?: array{
 *             BackupConsistency?: 'CRASH_CONSISTENT'|'CRASH_CONSISTENT_FALLBACK_TO_NON_CONSISTENT'|'NON_CONSISTENT',
 *             PostBackupScript?: array,
 *             PreBackupScript?: array,
 *             ...,
 *         },
 *         VmwareVm?: array{
 *             BackupConsistency?: 'APP_CONSISTENT'|'APP_CONSISTENT_FALLBACK_TO_CRASH_CONSISTENT'|'CRASH_CONSISTENT',
 *             ...,
 *         },
 *         ...,
 *     },
 *     TargetTagsOnCreate?: array<string, string>,
 *     TargetTagKeysToSync?: list<string>,
 *     AutoDeleteNotFoundTargetsAfterDays?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateResourceTarget(array $args = [])
 * @phpstan-method \Aws\Result updateResourceTarget(array{
 *     Arn?: string,
 *     Name?: string,
 *     TargetConfiguration?: array{
 *         MssqlDatabase?: array{
 *             FullBackupAfterDays?: int,
 *             FullBackupAfterScheduleExpression?: string,
 *             BackupStreamCount?: int,
 *             IsCopyOnlyFull?: bool,
 *             LogBackupFrequencyInMinutes?: int,
 *             ...,
 *         },
 *         NasFilesystem?: array{AllowUnencryptedDataTransfer?: bool, ...},
 *         OracledbDatabase?: array{
 *             FullBackupAfterDays?: int,
 *             FullBackupAfterScheduleExpression?: string,
 *             BackupChannelCount?: int,
 *             BackupNodeHostName?: string,
 *             LogBackupFrequencyInMinutes?: int,
 *             LogRetentionOnHostInHours?: int,
 *             ...,
 *         },
 *         ServerFilesystem?: array{
 *             BackupConsistency?: 'CRASH_CONSISTENT'|'CRASH_CONSISTENT_FALLBACK_TO_NON_CONSISTENT'|'NON_CONSISTENT',
 *             PostBackupScript?: array,
 *             PreBackupScript?: array,
 *             ...,
 *         },
 *         VmwareVm?: array{
 *             BackupConsistency?: 'APP_CONSISTENT'|'APP_CONSISTENT_FALLBACK_TO_CRASH_CONSISTENT'|'CRASH_CONSISTENT',
 *             ...,
 *         },
 *         ...,
 *     },
 *     TargetConfigurationSource?: 'PROVIDER'|'TARGET',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateResourceTargetAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateResourceTargetAsync(array{
 *     Arn?: string,
 *     Name?: string,
 *     TargetConfiguration?: array{
 *         MssqlDatabase?: array{
 *             FullBackupAfterDays?: int,
 *             FullBackupAfterScheduleExpression?: string,
 *             BackupStreamCount?: int,
 *             IsCopyOnlyFull?: bool,
 *             LogBackupFrequencyInMinutes?: int,
 *             ...,
 *         },
 *         NasFilesystem?: array{AllowUnencryptedDataTransfer?: bool, ...},
 *         OracledbDatabase?: array{
 *             FullBackupAfterDays?: int,
 *             FullBackupAfterScheduleExpression?: string,
 *             BackupChannelCount?: int,
 *             BackupNodeHostName?: string,
 *             LogBackupFrequencyInMinutes?: int,
 *             LogRetentionOnHostInHours?: int,
 *             ...,
 *         },
 *         ServerFilesystem?: array{
 *             BackupConsistency?: 'CRASH_CONSISTENT'|'CRASH_CONSISTENT_FALLBACK_TO_NON_CONSISTENT'|'NON_CONSISTENT',
 *             PostBackupScript?: array,
 *             PreBackupScript?: array,
 *             ...,
 *         },
 *         VmwareVm?: array{
 *             BackupConsistency?: 'APP_CONSISTENT'|'APP_CONSISTENT_FALLBACK_TO_CRASH_CONSISTENT'|'CRASH_CONSISTENT',
 *             ...,
 *         },
 *         ...,
 *     },
 *     TargetConfigurationSource?: 'PROVIDER'|'TARGET',
 *     ...,
 * } $args = [])
 * @method \Aws\Result verifyNodes(array $args = [])
 * @phpstan-method \Aws\Result verifyNodes(array{ApplianceArn?: string, NodeArns?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise verifyNodesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise verifyNodesAsync(array{ApplianceArn?: string, NodeArns?: list<string>, ...} $args = [])
 */
class BackupExternalClient extends AwsClient {}
