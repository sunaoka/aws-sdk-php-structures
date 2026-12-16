<?php

namespace Sunaoka\Aws\Structures\CODA\UpdateSettings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SessionContextMapping $SessionContextMapping
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 */
class SettingsDetail extends Shape
{
    /**
     * @param array{
     *     SessionContextMapping: SessionContextMapping,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
