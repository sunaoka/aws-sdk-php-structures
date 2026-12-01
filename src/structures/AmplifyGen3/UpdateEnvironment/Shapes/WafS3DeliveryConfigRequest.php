<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED' $Status
 * @property int<0, 100>|null $SamplingRate
 * @property 'ALL_REQUESTS'|'BLOCKED_ONLY'|null $Scope
 * @property string|null $BucketArn
 */
class WafS3DeliveryConfigRequest extends Shape
{
    /**
     * @param array{
     *     Status: 'ENABLED'|'DISABLED',
     *     SamplingRate?: int<0, 100>|null,
     *     Scope?: 'ALL_REQUESTS'|'BLOCKED_ONLY'|null,
     *     BucketArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
