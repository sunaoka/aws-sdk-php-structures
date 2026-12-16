<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\GetPrincipalOfferTerms;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $locale
 * @property string $principalOfferId
 * @property int<1, 25>|null $maxResults
 * @property string|null $nextToken
 */
class GetPrincipalOfferTermsRequest extends Request
{
    /**
     * @param array{
     *     locale?: string|null,
     *     principalOfferId: string,
     *     maxResults?: int<1, 25>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
