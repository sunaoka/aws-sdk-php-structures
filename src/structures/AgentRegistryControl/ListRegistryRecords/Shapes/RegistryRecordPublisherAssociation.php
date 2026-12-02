<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\ListRegistryRecords\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $publicIdentifier
 * @property string $publisherArn
 * @property 'PENDING_APPROVAL'|'APPROVED'|'REJECTED'|'SUSPENDED' $status
 * @property string|null $statusReason
 */
class RegistryRecordPublisherAssociation extends Shape
{
    /**
     * @param array{
     *     publicIdentifier: string,
     *     publisherArn: string,
     *     status: 'PENDING_APPROVAL'|'APPROVED'|'REJECTED'|'SUSPENDED',
     *     statusReason?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
