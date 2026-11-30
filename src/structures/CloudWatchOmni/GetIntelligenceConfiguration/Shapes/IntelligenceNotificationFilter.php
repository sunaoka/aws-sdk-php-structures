<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\GetIntelligenceConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $services
 * @property 'LOW'|'MEDIUM'|'HIGH'|null $minimumSeverity
 */
class IntelligenceNotificationFilter extends Shape
{
    /**
     * @param array{
     *     services?: list<string>|null,
     *     minimumSeverity?: 'LOW'|'MEDIUM'|'HIGH'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
