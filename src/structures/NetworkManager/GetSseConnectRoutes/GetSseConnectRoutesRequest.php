<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetSseConnectRoutes;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $SseConnectId
 * @property string $RegionName
 * @property int<1, 500>|null $MaxResults
 * @property string|null $NextToken
 * @property array<string, list<string>>|null $DestinationFilters
 * @property list<string>|null $ExactCidrMatches
 */
class GetSseConnectRoutesRequest extends Request
{
    /**
     * @param array{
     *     SseConnectId: string,
     *     RegionName: string,
     *     MaxResults?: int<1, 500>|null,
     *     NextToken?: string|null,
     *     DestinationFilters?: array<string, list<string>>|null,
     *     ExactCidrMatches?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
