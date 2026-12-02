<?php

namespace Sunaoka\Aws\Structures\Assurance\GetResourceActivitiesQueryResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $sessionId
 */
class SessionDetail extends Shape
{
    /**
     * @param array{sessionId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
