<?php

namespace Sunaoka\Aws\Structures\Assurance\GetResourceActivitiesQueryResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $resourceType
 * @property string $arn
 * @property 'WRITE'|'READ' $accessType
 * @property int $successCount
 * @property int $failureCount
 */
class ResourceCallDetail extends Shape
{
    /**
     * @param array{
     *     resourceType?: string|null,
     *     arn: string,
     *     accessType: 'WRITE'|'READ',
     *     successCount: int,
     *     failureCount: int
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
