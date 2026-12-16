<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\BatchGetProduct;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<Shapes\BatchGetProductRequestEntry> $requests
 */
class BatchGetProductRequest extends Request
{
    /**
     * @param array{requests: list<Shapes\BatchGetProductRequestEntry>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
