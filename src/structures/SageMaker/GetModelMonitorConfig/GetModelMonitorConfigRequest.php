<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetModelMonitorConfig;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ModelMonitorConfigNameOrArn
 */
class GetModelMonitorConfigRequest extends Request
{
    /**
     * @param array{ModelMonitorConfigNameOrArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
