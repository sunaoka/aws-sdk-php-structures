<?php

namespace Sunaoka\Aws\Structures\CODA\ListLinkedAccounts\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $LinkedAccountArn
 * @property string|null $DisplayName
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 */
class LinkedAccountSummary extends Shape
{
    /**
     * @param array{
     *     LinkedAccountArn: string,
     *     DisplayName?: string|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
