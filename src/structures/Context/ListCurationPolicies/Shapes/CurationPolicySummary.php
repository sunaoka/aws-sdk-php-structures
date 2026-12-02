<?php

namespace Sunaoka\Aws\Structures\Context\ListCurationPolicies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property string $arn
 * @property string $name
 * @property string|null $lastPublishedVersion
 * @property string $revisionId
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property int<1, 15552000>|null $autoRejectAfterSeconds
 * @property 'DRAFT'|'ACTIVE'|'DELETED' $status
 */
class CurationPolicySummary extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     arn: string,
     *     name: string,
     *     lastPublishedVersion?: string|null,
     *     revisionId: string,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult,
     *     autoRejectAfterSeconds?: int<1, 15552000>|null,
     *     status: 'DRAFT'|'ACTIVE'|'DELETED'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
