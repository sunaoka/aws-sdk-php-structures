<?php

namespace Sunaoka\Aws\Structures\Assurance\StartResourceActivitiesQuery\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'sessionId' $name
 * @property list<string> $values
 */
class ResourceActivitiesFilter extends Shape
{
    /**
     * @param array{
     *     name: 'sessionId',
     *     values: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
