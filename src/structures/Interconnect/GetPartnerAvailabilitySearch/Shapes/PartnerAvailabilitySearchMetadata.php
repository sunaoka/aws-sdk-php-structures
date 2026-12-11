<?php

namespace Sunaoka\Aws\Structures\Interconnect\GetPartnerAvailabilitySearch\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property 'PENDING'|'PARTIAL'|'COMPLETE'|'FAILED' $status
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property Address $address
 */
class PartnerAvailabilitySearchMetadata extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     status: 'PENDING'|'PARTIAL'|'COMPLETE'|'FAILED',
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult,
     *     address: Address
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
