<?php

namespace Sunaoka\Aws\Structures\NetworkManager\ListCoreNetworkDryRunRoutes;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CoreNetworkId
 * @property string $EdgeLocation
 * @property string|null $SegmentName
 * @property string|null $NetworkFunctionGroupName
 * @property int $PolicyVersionId
 * @property list<string>|null $ExactCidrMatches
 * @property list<string>|null $LongestPrefixMatches
 * @property list<string>|null $SubnetOfMatches
 * @property list<string>|null $SupernetOfMatches
 * @property list<string>|null $PrefixListIds
 * @property list<'ACTIVE'|'BLACKHOLE'|'PENDING_DEPLOYMENT'>|null $States
 * @property list<'PROPAGATED'|'STATIC'|'SYSTEM'>|null $Types
 * @property array<string, list<string>>|null $DestinationFilters
 * @property list<'ADDED'|'REMOVED'|'UPDATED'|'NO_CHANGES'>|null $DryRunChangeStates
 * @property bool|null $IsOverlappingRoute
 * @property int<1, 500>|null $MaxResults
 * @property string|null $NextToken
 */
class ListCoreNetworkDryRunRoutesRequest extends Request
{
    /**
     * @param array{
     *     CoreNetworkId: string,
     *     EdgeLocation: string,
     *     SegmentName?: string|null,
     *     NetworkFunctionGroupName?: string|null,
     *     PolicyVersionId: int,
     *     ExactCidrMatches?: list<string>|null,
     *     LongestPrefixMatches?: list<string>|null,
     *     SubnetOfMatches?: list<string>|null,
     *     SupernetOfMatches?: list<string>|null,
     *     PrefixListIds?: list<string>|null,
     *     States?: list<'ACTIVE'|'BLACKHOLE'|'PENDING_DEPLOYMENT'>|null,
     *     Types?: list<'PROPAGATED'|'STATIC'|'SYSTEM'>|null,
     *     DestinationFilters?: array<string, list<string>>|null,
     *     DryRunChangeStates?: list<'ADDED'|'REMOVED'|'UPDATED'|'NO_CHANGES'>|null,
     *     IsOverlappingRoute?: bool|null,
     *     MaxResults?: int<1, 500>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
