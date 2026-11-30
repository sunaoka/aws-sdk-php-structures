<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateSpace\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $region
 */
class SpaceIdentityCenterConfiguration extends Shape
{
    /**
     * @param array{region: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
