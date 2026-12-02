<?php

namespace Sunaoka\Aws\Structures\Assurance\GetControlGroup\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'MANAGED'|'CUSTOM' $type
 * @property string|null $framework
 * @property string|null $controlId
 * @property string|null $frameworkVersion
 * @property string|null $title
 * @property string|null $description
 * @property 'ACTIVE'|'PENDING'|'PRE_PROD'|null $status
 */
class ControlGroup extends Shape
{
    /**
     * @param array{
     *     type: 'MANAGED'|'CUSTOM',
     *     framework?: string|null,
     *     controlId?: string|null,
     *     frameworkVersion?: string|null,
     *     title?: string|null,
     *     description?: string|null,
     *     status?: 'ACTIVE'|'PENDING'|'PRE_PROD'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
