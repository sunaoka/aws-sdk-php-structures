<?php

namespace Sunaoka\Aws\Structures\BackupExternal;

class BackupExternalClient extends \Aws\BackupExternal\BackupExternalClient
{
    use AssociateDisk\AssociateDiskTrait;
    use CreateAppliance\CreateApplianceTrait;
    use CreateResourceProvider\CreateResourceProviderTrait;
    use DeleteAppliance\DeleteApplianceTrait;
    use DeleteNode\DeleteNodeTrait;
    use DeleteResourceProvider\DeleteResourceProviderTrait;
    use DeleteResourceTarget\DeleteResourceTargetTrait;
    use GetActivationCredentials\GetActivationCredentialsTrait;
    use GetAgentDownload\GetAgentDownloadTrait;
    use GetAgentUpgradeSettings\GetAgentUpgradeSettingsTrait;
    use GetAppliance\GetApplianceTrait;
    use GetApplianceSizingRecommendation\GetApplianceSizingRecommendationTrait;
    use GetNode\GetNodeTrait;
    use GetResourceProvider\GetResourceProviderTrait;
    use GetResourceTarget\GetResourceTargetTrait;
    use ListAppliances\ListAppliancesTrait;
    use ListDisks\ListDisksTrait;
    use ListNodes\ListNodesTrait;
    use ListResourceProviders\ListResourceProvidersTrait;
    use ListResourceTargets\ListResourceTargetsTrait;
    use ListTags\ListTagsTrait;
    use PutAgentUpgradeSettings\PutAgentUpgradeSettingsTrait;
    use StartResourceProviderAgentUpgrade\StartResourceProviderAgentUpgradeTrait;
    use StartResourceProviderMigration\StartResourceProviderMigrationTrait;
    use StartResourceProviderSync\StartResourceProviderSyncTrait;
    use TagResource\TagResourceTrait;
    use UntagResource\UntagResourceTrait;
    use UpdateAppliance\UpdateApplianceTrait;
    use UpdateResourceProvider\UpdateResourceProviderTrait;
    use UpdateResourceTarget\UpdateResourceTargetTrait;
    use VerifyNodes\VerifyNodesTrait;
}
