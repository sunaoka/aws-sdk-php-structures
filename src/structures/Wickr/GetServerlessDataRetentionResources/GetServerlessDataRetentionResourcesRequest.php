<?php

namespace Sunaoka\Aws\Structures\Wickr\GetServerlessDataRetentionResources;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $networkId
 */
class GetServerlessDataRetentionResourcesRequest extends Request
{
    /**
     * @param array{networkId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
