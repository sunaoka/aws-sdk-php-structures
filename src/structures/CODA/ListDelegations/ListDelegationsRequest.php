<?php

namespace Sunaoka\Aws\Structures\CODA\ListDelegations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 * @property 'INCOMING'|'OUTGOING'|null $Direction
 * @property list<Shapes\DelegationStatusFilter>|null $Status
 * @property list<Shapes\RenewalStatusFilter>|null $RenewalStatus
 * @property list<Shapes\StringFilter>|null $TargetAccountId
 */
class ListDelegationsRequest extends Request
{
    /**
     * @param array{
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null,
     *     Direction?: 'INCOMING'|'OUTGOING'|null,
     *     Status?: list<Shapes\DelegationStatusFilter>|null,
     *     RenewalStatus?: list<Shapes\RenewalStatusFilter>|null,
     *     TargetAccountId?: list<Shapes\StringFilter>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
