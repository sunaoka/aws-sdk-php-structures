<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateAlert\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'sns'|'slack'|'pagerduty'|'investigation' $type
 * @property string $arn
 * @property array<string, string>|null $metadata
 */
class NotificationTarget extends Shape
{
    /**
     * @param array{
     *     type: 'sns'|'slack'|'pagerduty'|'investigation',
     *     arn: string,
     *     metadata?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
