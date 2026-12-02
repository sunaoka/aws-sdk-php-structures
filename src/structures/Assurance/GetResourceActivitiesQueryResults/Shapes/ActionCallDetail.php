<?php

namespace Sunaoka\Aws\Structures\Assurance\GetResourceActivitiesQueryResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $service
 * @property string $api
 * @property int $successCount
 * @property int $failureCount
 */
class ActionCallDetail extends Shape
{
    /**
     * @param array{
     *     service: string,
     *     api: string,
     *     successCount: int,
     *     failureCount: int
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
