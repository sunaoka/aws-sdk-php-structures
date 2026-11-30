<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateDomain\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool $enabled
 */
class IdentityCenterCrossRegionConfiguration extends Shape
{
    /**
     * @param array{enabled: bool} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
