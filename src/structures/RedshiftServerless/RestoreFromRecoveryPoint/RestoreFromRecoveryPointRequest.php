<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\RestoreFromRecoveryPoint;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $recoveryPointId
 * @property string $namespaceName
 * @property string $workgroupName
 * @property bool|null $maintainIntegration
 */
class RestoreFromRecoveryPointRequest extends Request
{
    /**
     * @param array{
     *     recoveryPointId: string,
     *     namespaceName: string,
     *     workgroupName: string,
     *     maintainIntegration?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
