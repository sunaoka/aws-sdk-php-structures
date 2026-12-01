<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DatabaseCloudWatchLogsDeliveryConfigRequest|null $CloudWatchLogsConfig
 * @property DatabaseS3DeliveryConfigRequest|null $S3Config
 */
class DatabaseLogConfigRequest extends Shape
{
    /**
     * @param array{
     *     CloudWatchLogsConfig?: DatabaseCloudWatchLogsDeliveryConfigRequest|null,
     *     S3Config?: DatabaseS3DeliveryConfigRequest|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
