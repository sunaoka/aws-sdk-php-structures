<?php

namespace Sunaoka\Aws\Structures\Assurance\PublishFramework\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'MANAGED'|'CUSTOM' $type
 * @property string|null $frameworkName
 * @property string|null $environment
 * @property string|null $frameworkVersion
 * @property string|null $title
 * @property string|null $description
 * @property 'ACTIVE'|'PENDING'|'PRE_PROD'|null $status
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class Framework extends Shape
{
    /**
     * @param array{
     *     type: 'MANAGED'|'CUSTOM',
     *     frameworkName?: string|null,
     *     environment?: string|null,
     *     frameworkVersion?: string|null,
     *     title?: string|null,
     *     description?: string|null,
     *     status?: 'ACTIVE'|'PENDING'|'PRE_PROD'|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
