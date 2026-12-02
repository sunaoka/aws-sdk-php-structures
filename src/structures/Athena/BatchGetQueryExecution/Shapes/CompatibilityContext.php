<?php

namespace Sunaoka\Aws\Structures\Athena\BatchGetQueryExecution\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Id
 * @property string|null $SourceQueryExecutionId
 * @property string|null $SourceWorkGroup
 */
class CompatibilityContext extends Shape
{
    /**
     * @param array{
     *     Id?: string|null,
     *     SourceQueryExecutionId?: string|null,
     *     SourceWorkGroup?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
