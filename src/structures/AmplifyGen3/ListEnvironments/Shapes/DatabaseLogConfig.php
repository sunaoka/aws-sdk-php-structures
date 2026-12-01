<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListEnvironments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DatabaseCloudWatchLogsDeliveryConfig|null $CloudWatchLogsConfig
 * @property DatabaseS3DeliveryConfig|null $S3Config
 */
class DatabaseLogConfig extends Shape
{
    /**
     * @param array{
     *     CloudWatchLogsConfig?: DatabaseCloudWatchLogsDeliveryConfig|null,
     *     S3Config?: DatabaseS3DeliveryConfig|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
