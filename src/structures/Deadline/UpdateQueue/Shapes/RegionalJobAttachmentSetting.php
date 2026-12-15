<?php

namespace Sunaoka\Aws\Structures\Deadline\UpdateQueue\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $region
 * @property string $s3BucketName
 * @property string $rootPrefix
 */
class RegionalJobAttachmentSetting extends Shape
{
    /**
     * @param array{
     *     region: string,
     *     s3BucketName: string,
     *     rootPrefix: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
