<?php

namespace Sunaoka\Aws\Structures\Deadline\CreateQueue\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $s3BucketName
 * @property string $rootPrefix
 * @property MultiRegionJobAttachmentSettings|null $multiRegionSettings
 */
class JobAttachmentSettings extends Shape
{
    /**
     * @param array{
     *     s3BucketName: string,
     *     rootPrefix: string,
     *     multiRegionSettings?: MultiRegionJobAttachmentSettings|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
