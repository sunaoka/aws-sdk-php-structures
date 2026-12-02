<?php

namespace Sunaoka\Aws\Structures\Assurance\ListControlGroups\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'MANAGED'|'CUSTOM' $type
 * @property string $controlId
 * @property string|null $framework
 * @property string|null $frameworkVersion
 * @property string $title
 * @property string|null $description
 * @property 'ACTIVE'|'PENDING'|'PRE_PROD'|null $status
 */
class ControlGroupSummary extends Shape
{
    /**
     * @param array{
     *     type: 'MANAGED'|'CUSTOM',
     *     controlId: string,
     *     framework?: string|null,
     *     frameworkVersion?: string|null,
     *     title: string,
     *     description?: string|null,
     *     status?: 'ACTIVE'|'PENDING'|'PRE_PROD'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
