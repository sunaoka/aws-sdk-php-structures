<?php

namespace Sunaoka\Aws\Structures\Assurance\ListFrameworks\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'MANAGED'|'CUSTOM' $type
 * @property string|null $framework
 * @property string|null $environment
 * @property string|null $frameworkVersion
 * @property string|null $title
 * @property 'ACTIVE'|'PENDING'|'PRE_PROD'|null $status
 */
class FrameworkSummary extends Shape
{
    /**
     * @param array{
     *     type: 'MANAGED'|'CUSTOM',
     *     framework?: string|null,
     *     environment?: string|null,
     *     frameworkVersion?: string|null,
     *     title?: string|null,
     *     status?: 'ACTIVE'|'PENDING'|'PRE_PROD'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
