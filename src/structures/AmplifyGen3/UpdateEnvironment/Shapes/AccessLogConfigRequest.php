<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CloudWatchLogsDeliveryConfigRequest|null $CloudWatchLogsConfig
 * @property S3DeliveryConfigRequest|null $S3Config
 */
class AccessLogConfigRequest extends Shape
{
    /**
     * @param array{
     *     CloudWatchLogsConfig?: CloudWatchLogsDeliveryConfigRequest|null,
     *     S3Config?: S3DeliveryConfigRequest|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
