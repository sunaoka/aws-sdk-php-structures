<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListEnvironments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property WafCloudWatchLogsDeliveryConfig|null $CloudWatchLogsConfig
 * @property WafS3DeliveryConfig|null $S3Config
 */
class WafLogConfig extends Shape
{
    /**
     * @param array{
     *     CloudWatchLogsConfig?: WafCloudWatchLogsDeliveryConfig|null,
     *     S3Config?: WafS3DeliveryConfig|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
