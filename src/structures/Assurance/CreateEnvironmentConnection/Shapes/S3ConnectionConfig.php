<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateEnvironmentConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $sourceUri
 * @property string|null $expectedBucketOwner
 */
class S3ConnectionConfig extends Shape
{
    /**
     * @param array{
     *     sourceUri: string,
     *     expectedBucketOwner?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
