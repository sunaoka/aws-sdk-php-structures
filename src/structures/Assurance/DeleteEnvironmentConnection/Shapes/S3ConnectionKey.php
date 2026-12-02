<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteEnvironmentConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $sourceUri
 */
class S3ConnectionKey extends Shape
{
    /**
     * @param array{sourceUri: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
