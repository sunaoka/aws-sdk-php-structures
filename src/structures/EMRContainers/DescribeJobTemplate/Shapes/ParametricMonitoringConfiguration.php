<?php

namespace Sunaoka\Aws\Structures\EMRContainers\DescribeJobTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $persistentAppUI
 * @property ParametricCloudWatchMonitoringConfiguration|null $cloudWatchMonitoringConfiguration
 * @property ParametricS3MonitoringConfiguration|null $s3MonitoringConfiguration
 * @property ManagedLogs|null $managedLogs
 */
class ParametricMonitoringConfiguration extends Shape
{
    /**
     * @param array{
     *     persistentAppUI?: string|null,
     *     cloudWatchMonitoringConfiguration?: ParametricCloudWatchMonitoringConfiguration|null,
     *     s3MonitoringConfiguration?: ParametricS3MonitoringConfiguration|null,
     *     managedLogs?: ManagedLogs|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
