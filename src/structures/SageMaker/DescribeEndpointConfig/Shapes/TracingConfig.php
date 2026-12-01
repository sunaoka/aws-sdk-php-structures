<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeEndpointConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool $EnableTracing
 * @property int<0, 100> $InitialSamplingPercentage
 * @property string|null $LargePayloadDeliveryS3Uri
 * @property string|null $KmsKeyId
 */
class TracingConfig extends Shape
{
    /**
     * @param array{
     *     EnableTracing: bool,
     *     InitialSamplingPercentage: int<0, 100>,
     *     LargePayloadDeliveryS3Uri?: string|null,
     *     KmsKeyId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
