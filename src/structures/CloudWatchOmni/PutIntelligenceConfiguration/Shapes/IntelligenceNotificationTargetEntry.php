<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutIntelligenceConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $targetId
 * @property IntelligenceNotificationTarget $target
 * @property IntelligenceNotificationFilter|null $filter
 */
class IntelligenceNotificationTargetEntry extends Shape
{
    /**
     * @param array{
     *     targetId?: string|null,
     *     target: IntelligenceNotificationTarget,
     *     filter?: IntelligenceNotificationFilter|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
