<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult|null $recordedAt
 * @property string $message
 */
class TelemetrySample extends Shape
{
    /**
     * @param array{
     *     recordedAt?: \Aws\Api\DateTimeResult|null,
     *     message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
