<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListApiKeys\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ApiKeyId
 * @property 'ACTIVE'|'INACTIVE' $Status
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 */
class ApiKeySummary extends Shape
{
    /**
     * @param array{
     *     ApiKeyId: string,
     *     Status: 'ACTIVE'|'INACTIVE',
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
