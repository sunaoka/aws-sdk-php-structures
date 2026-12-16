<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\GetPrincipalOffer;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $locale
 * @property string $principalOfferId
 */
class GetPrincipalOfferRequest extends Request
{
    /**
     * @param array{
     *     locale?: string|null,
     *     principalOfferId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
