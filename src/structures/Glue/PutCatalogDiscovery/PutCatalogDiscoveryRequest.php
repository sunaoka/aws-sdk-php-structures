<?php

namespace Sunaoka\Aws\Structures\Glue\PutCatalogDiscovery;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'OPTED_IN'|'OPTED_OUT'|null $Mode
 */
class PutCatalogDiscoveryRequest extends Request
{
    /**
     * @param array{Mode?: 'OPTED_IN'|'OPTED_OUT'|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
