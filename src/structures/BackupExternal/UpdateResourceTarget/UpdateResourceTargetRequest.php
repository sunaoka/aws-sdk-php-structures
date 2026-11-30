<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateResourceTarget;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Arn
 * @property string|null $Name
 * @property Shapes\ResourceTargetConfiguration|null $TargetConfiguration
 * @property 'PROVIDER'|'TARGET'|null $TargetConfigurationSource
 */
class UpdateResourceTargetRequest extends Request
{
    /**
     * @param array{
     *     Arn: string,
     *     Name?: string|null,
     *     TargetConfiguration?: Shapes\ResourceTargetConfiguration|null,
     *     TargetConfigurationSource?: 'PROVIDER'|'TARGET'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
