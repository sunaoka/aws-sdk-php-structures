<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateResourceProvider;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Arn
 * @property string|null $Name
 * @property Shapes\ResourceProviderConfiguration|null $ProviderConfiguration
 * @property string|null $SecretConfigurationArn
 * @property Shapes\ResourceTargetConfigurations|null $TargetConfiguration
 * @property array<string, string>|null $TargetTagsOnCreate
 * @property list<string>|null $TargetTagKeysToSync
 * @property int<-1, max>|null $AutoDeleteNotFoundTargetsAfterDays
 */
class UpdateResourceProviderRequest extends Request
{
    /**
     * @param array{
     *     Arn: string,
     *     Name?: string|null,
     *     ProviderConfiguration?: Shapes\ResourceProviderConfiguration|null,
     *     SecretConfigurationArn?: string|null,
     *     TargetConfiguration?: Shapes\ResourceTargetConfigurations|null,
     *     TargetTagsOnCreate?: array<string, string>|null,
     *     TargetTagKeysToSync?: list<string>|null,
     *     AutoDeleteNotFoundTargetsAfterDays?: int<-1, max>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
