<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetNetworkRoutes;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $GlobalNetworkId
 * @property Shapes\RouteTableIdentifier $RouteTableIdentifier
 * @property list<string>|null $ExactCidrMatches
 * @property list<string>|null $LongestPrefixMatches
 * @property list<string>|null $SubnetOfMatches
 * @property list<string>|null $SupernetOfMatches
 * @property list<string>|null $PrefixListIds
 * @property list<'ACTIVE'|'BLACKHOLE'|'PENDING_DEPLOYMENT'>|null $States
 * @property list<'PROPAGATED'|'STATIC'|'SYSTEM'>|null $Types
 * @property array<string, list<string>>|null $DestinationFilters
 * @property int<1, 500>|null $MaxResults
 * @property string|null $NextToken
 */
class GetNetworkRoutesRequest extends Request
{
    /**
     * @param array{
     *     GlobalNetworkId: string,
     *     RouteTableIdentifier: Shapes\RouteTableIdentifier,
     *     ExactCidrMatches?: list<string>|null,
     *     LongestPrefixMatches?: list<string>|null,
     *     SubnetOfMatches?: list<string>|null,
     *     SupernetOfMatches?: list<string>|null,
     *     PrefixListIds?: list<string>|null,
     *     States?: list<'ACTIVE'|'BLACKHOLE'|'PENDING_DEPLOYMENT'>|null,
     *     Types?: list<'PROPAGATED'|'STATIC'|'SYSTEM'>|null,
     *     DestinationFilters?: array<string, list<string>>|null,
     *     MaxResults?: int<1, 500>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
