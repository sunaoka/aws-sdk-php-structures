<?php

namespace Sunaoka\Aws\Structures\Assurance\PutControlStatusOverride\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'NOT_APPLICABLE'|'NONE' $type
 * @property string $justification
 * @property string $declaredBy
 * @property \Aws\Api\DateTimeResult $declaredAt
 */
class StatusOverride extends Shape
{
    /**
     * @param array{
     *     type: 'NOT_APPLICABLE'|'NONE',
     *     justification: string,
     *     declaredBy: string,
     *     declaredAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
