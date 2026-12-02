<?php

namespace Sunaoka\Aws\Structures\Assurance\GetResourceActivitiesQueryResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ActionCallDetail|null $actionDetail
 * @property ResourceCallDetail|null $resourceDetail
 * @property SessionDetail|null $sessionDetail
 */
class ResourceActivitiesEntry extends Shape
{
    /**
     * @param array{
     *     actionDetail?: ActionCallDetail|null,
     *     resourceDetail?: ResourceCallDetail|null,
     *     sessionDetail?: SessionDetail|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
