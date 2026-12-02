<?php

namespace Sunaoka\Aws\Structures\Sts\GetTrustBundles;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ProviderArn
 */
class GetTrustBundlesRequest extends Request
{
    /**
     * @param array{ProviderArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
