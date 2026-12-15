<?php

namespace Sunaoka\Aws\Structures\Deadline\CreateQueue\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<RegionalJobAttachmentSetting> $regions
 */
class MultiRegionJobAttachmentSettings extends Shape
{
    /**
     * @param array{regions: list<RegionalJobAttachmentSetting>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
