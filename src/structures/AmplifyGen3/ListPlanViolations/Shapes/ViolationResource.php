<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListPlanViolations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Arn
 */
class ViolationResource extends Shape
{
    /**
     * @param array{Arn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
