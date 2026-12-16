<?php

namespace Sunaoka\Aws\Structures\CODA\ListCapabilityGrants;

use Sunaoka\Aws\Structures\Request;

/**
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 * @property list<Shapes\StringFilter>|null $AccessGroupArn
 * @property list<Shapes\StringFilter>|null $CapabilityArn
 * @property list<Shapes\StringFilter>|null $DelegationArn
 * @property list<Shapes\StringFilter>|null $LinkedAccountArn
 * @property list<Shapes\GrantStatusFilter>|null $Status
 * @property list<Shapes\GrantTypeFilter>|null $Type
 */
class ListCapabilityGrantsRequest extends Request
{
    /**
     * @param array{
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null,
     *     AccessGroupArn?: list<Shapes\StringFilter>|null,
     *     CapabilityArn?: list<Shapes\StringFilter>|null,
     *     DelegationArn?: list<Shapes\StringFilter>|null,
     *     LinkedAccountArn?: list<Shapes\StringFilter>|null,
     *     Status?: list<Shapes\GrantStatusFilter>|null,
     *     Type?: list<Shapes\GrantTypeFilter>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
