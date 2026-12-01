<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListEnvironments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CloudWatchLogsDeliveryConfig|null $CloudWatchLogsConfig
 * @property S3DeliveryConfig|null $S3Config
 */
class AccessLogConfig extends Shape
{
    /**
     * @param array{
     *     CloudWatchLogsConfig?: CloudWatchLogsDeliveryConfig|null,
     *     S3Config?: S3DeliveryConfig|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
