<?php

namespace Sunaoka\Aws\Structures\Emr\PutSystemTablesConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ALL'|'NONE' $Mode
 */
class SystemTablesSelection extends Shape
{
    /**
     * @param array{Mode: 'ALL'|'NONE'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
