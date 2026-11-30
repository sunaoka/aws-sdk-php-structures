<?php

namespace Sunaoka\Aws\Structures\EMRContainers\DescribeVirtualCluster\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $id
 * @property string|null $name
 * @property string|null $arn
 * @property 'RUNNING'|'TERMINATING'|'TERMINATED'|'ARRESTED'|'SUBMITTED'|'BOOTSTRAPPING'|'TERMINATED_WITH_ERRORS'|null $state
 * @property ContainerProvider|null $containerProvider
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property array<string, string>|null $tags
 * @property string|null $securityConfigurationId
 * @property bool|null $sessionEnabled
 * @property SchedulerConfiguration|null $schedulerConfiguration
 * @property SchedulerStatus|null $schedulerStatus
 * @property string|null $stateDetails
 * @property 'INTERNAL_ERROR'|'USER_ERROR'|'VALIDATION_ERROR'|'CLUSTER_UNAVAILABLE'|null $failureReason
 */
class VirtualCluster extends Shape
{
    /**
     * @param array{
     *     id?: string|null,
     *     name?: string|null,
     *     arn?: string|null,
     *     state?: 'RUNNING'|'TERMINATING'|'TERMINATED'|'ARRESTED'|'SUBMITTED'|'BOOTSTRAPPING'|'TERMINATED_WITH_ERRORS'|null,
     *     containerProvider?: ContainerProvider|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     tags?: array<string, string>|null,
     *     securityConfigurationId?: string|null,
     *     sessionEnabled?: bool|null,
     *     schedulerConfiguration?: SchedulerConfiguration|null,
     *     schedulerStatus?: SchedulerStatus|null,
     *     stateDetails?: string|null,
     *     failureReason?: 'INTERNAL_ERROR'|'USER_ERROR'|'VALIDATION_ERROR'|'CLUSTER_UNAVAILABLE'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
