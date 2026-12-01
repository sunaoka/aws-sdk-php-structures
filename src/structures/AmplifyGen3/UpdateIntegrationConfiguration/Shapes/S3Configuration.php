<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateIntegrationConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $BucketArn
 */
class S3Configuration extends Shape
{
    /**
     * @param array{BucketArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
