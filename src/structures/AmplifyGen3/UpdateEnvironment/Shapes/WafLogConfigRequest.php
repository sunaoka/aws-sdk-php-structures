<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property WafCloudWatchLogsDeliveryConfigRequest|null $CloudWatchLogsConfig
 * @property WafS3DeliveryConfigRequest|null $S3Config
 */
class WafLogConfigRequest extends Shape
{
    /**
     * @param array{
     *     CloudWatchLogsConfig?: WafCloudWatchLogsDeliveryConfigRequest|null,
     *     S3Config?: WafS3DeliveryConfigRequest|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
