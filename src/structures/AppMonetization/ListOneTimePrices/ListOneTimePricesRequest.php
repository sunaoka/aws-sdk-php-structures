<?php

namespace Sunaoka\Aws\Structures\AppMonetization\ListOneTimePrices;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property 'DRAFT'|'PUBLISHED'|null $stage
 * @property int|null $maxResults
 * @property string|null $nextToken
 * @property 'sandbox'|'live' $scope
 */
class ListOneTimePricesRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     stage?: 'DRAFT'|'PUBLISHED'|null,
     *     maxResults?: int|null,
     *     nextToken?: string|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
