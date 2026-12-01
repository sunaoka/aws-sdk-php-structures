<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListModelMonitorConfigs\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ModelMonitorConfigArn
 * @property string $ModelMonitorConfigName
 * @property 'Creating'|'Active'|'Inactive'|'Updating'|'Deleting'|'Failed'|'DeleteFailed' $Status
 * @property ModelMonitorTarget $Target
 * @property \Aws\Api\DateTimeResult $CreatedAt
 */
class ModelMonitorConfigSummary extends Shape
{
    /**
     * @param array{
     *     ModelMonitorConfigArn: string,
     *     ModelMonitorConfigName: string,
     *     Status: 'Creating'|'Active'|'Inactive'|'Updating'|'Deleting'|'Failed'|'DeleteFailed',
     *     Target: ModelMonitorTarget,
     *     CreatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
