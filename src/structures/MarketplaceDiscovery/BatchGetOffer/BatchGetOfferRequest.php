<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\BatchGetOffer;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<Shapes\BatchGetOfferRequestEntry> $requests
 */
class BatchGetOfferRequest extends Request
{
    /**
     * @param array{requests: list<Shapes\BatchGetOfferRequestEntry>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
