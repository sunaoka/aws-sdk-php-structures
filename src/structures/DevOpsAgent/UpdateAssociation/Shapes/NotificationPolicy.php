<?php

namespace Sunaoka\Aws\Structures\DevOpsAgent\UpdateAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED'|null $delivery
 * @property NotificationFilter|null $filter
 */
class NotificationPolicy extends Shape
{
    /**
     * @param array{
     *     delivery?: 'ENABLED'|'DISABLED'|null,
     *     filter?: NotificationFilter|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
