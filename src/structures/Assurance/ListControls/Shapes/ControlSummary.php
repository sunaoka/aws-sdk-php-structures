<?php

namespace Sunaoka\Aws\Structures\Assurance\ListControls\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'MANAGED'|'CUSTOM' $type
 * @property string|null $controlId
 * @property string|null $title
 * @property string|null $description
 * @property 'automated-scan'|'document'|'hybrid'|null $workflowType
 * @property 'ACTIVE'|'PENDING'|'PRE_PROD'|null $status
 */
class ControlSummary extends Shape
{
    /**
     * @param array{
     *     type: 'MANAGED'|'CUSTOM',
     *     controlId?: string|null,
     *     title?: string|null,
     *     description?: string|null,
     *     workflowType?: 'automated-scan'|'document'|'hybrid'|null,
     *     status?: 'ACTIVE'|'PENDING'|'PRE_PROD'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
