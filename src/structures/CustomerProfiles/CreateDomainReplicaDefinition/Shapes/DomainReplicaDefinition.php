<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\CreateDomainReplicaDefinition\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Region
 * @property string $KmsKey
 * @property string|null $DeadLetterQueueUrl
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $LastUpdatedAt
 */
class DomainReplicaDefinition extends Shape
{
    /**
     * @param array{
     *     Region: string,
     *     KmsKey: string,
     *     DeadLetterQueueUrl?: string|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     LastUpdatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
