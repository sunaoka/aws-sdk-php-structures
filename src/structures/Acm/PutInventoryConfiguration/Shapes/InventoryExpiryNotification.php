<?php

namespace Sunaoka\Aws\Structures\Acm\PutInventoryConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $Enabled
 * @property 'SNS'|null $Channel
 * @property string|null $TopicArn
 * @property int<7, 90>|null $LeadTimeDays
 * @property 'ONCE'|'DAILY'|'WEEKLY'|null $Frequency
 */
class InventoryExpiryNotification extends Shape
{
    /**
     * @param array{
     *     Enabled?: bool|null,
     *     Channel?: 'SNS'|null,
     *     TopicArn?: string|null,
     *     LeadTimeDays?: int<7, 90>|null,
     *     Frequency?: 'ONCE'|'DAILY'|'WEEKLY'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
