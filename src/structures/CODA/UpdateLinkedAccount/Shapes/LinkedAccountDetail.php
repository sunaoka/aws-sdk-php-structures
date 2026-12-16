<?php

namespace Sunaoka\Aws\Structures\CODA\UpdateLinkedAccount\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $LinkedAccountArn
 * @property string|null $DisplayName
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 * @property array<string, string>|null $Tags
 */
class LinkedAccountDetail extends Shape
{
    /**
     * @param array{
     *     LinkedAccountArn: string,
     *     DisplayName?: string|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
