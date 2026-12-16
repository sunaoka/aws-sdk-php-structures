<?php

namespace Sunaoka\Aws\Structures\CODA\ListCapabilities;

use Sunaoka\Aws\Structures\Request;

/**
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 * @property 'SERVICE_PROVIDER'|'AWS_MANAGED' $OwnerType
 * @property list<Shapes\StringFilter>|null $Name
 * @property list<Shapes\CapabilityTypeFilter>|null $Type
 */
class ListCapabilitiesRequest extends Request
{
    /**
     * @param array{
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null,
     *     OwnerType: 'SERVICE_PROVIDER'|'AWS_MANAGED',
     *     Name?: list<Shapes\StringFilter>|null,
     *     Type?: list<Shapes\CapabilityTypeFilter>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
