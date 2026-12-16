<?php

namespace Sunaoka\Aws\Structures\CODA\ListAccessGroups;

use Sunaoka\Aws\Structures\Request;

/**
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 * @property list<Shapes\StringFilter>|null $Name
 * @property list<Shapes\StringFilter>|null $CapabilityGrantArn
 * @property list<Shapes\StringFilter>|null $LinkedAccountArn
 */
class ListAccessGroupsRequest extends Request
{
    /**
     * @param array{
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null,
     *     Name?: list<Shapes\StringFilter>|null,
     *     CapabilityGrantArn?: list<Shapes\StringFilter>|null,
     *     LinkedAccountArn?: list<Shapes\StringFilter>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
