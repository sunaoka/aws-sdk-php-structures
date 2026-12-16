<?php

namespace Sunaoka\Aws\Structures\DevOpsAgent\UpdateAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<'CRITICAL'|'HIGH'|'MEDIUM'|'LOW'|'MINIMAL'>|null $priorities
 * @property list<string>|null $sourceAssociationIds
 * @property list<'LINKED'|'SKIPPED'>|null $excludedTriageOutcomes
 */
class NotificationFilter extends Shape
{
    /**
     * @param array{
     *     priorities?: list<'CRITICAL'|'HIGH'|'MEDIUM'|'LOW'|'MINIMAL'>|null,
     *     sourceAssociationIds?: list<string>|null,
     *     excludedTriageOutcomes?: list<'LINKED'|'SKIPPED'>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
