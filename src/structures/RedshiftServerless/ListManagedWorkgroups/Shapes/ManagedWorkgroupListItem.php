<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ListManagedWorkgroups\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $managedWorkgroupName
 * @property string|null $managedWorkgroupId
 * @property string|null $sourceArn
 * @property 'CREATING'|'DELETING'|'MODIFYING'|'AVAILABLE'|'NOT_AVAILABLE'|null $status
 * @property \Aws\Api\DateTimeResult|null $creationDate
 */
class ManagedWorkgroupListItem extends Shape
{
    /**
     * @param array{
     *     managedWorkgroupName?: string|null,
     *     managedWorkgroupId?: string|null,
     *     sourceArn?: string|null,
     *     status?: 'CREATING'|'DELETING'|'MODIFYING'|'AVAILABLE'|'NOT_AVAILABLE'|null,
     *     creationDate?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
