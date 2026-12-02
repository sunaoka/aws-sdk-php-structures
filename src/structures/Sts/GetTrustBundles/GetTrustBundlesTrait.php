<?php

namespace Sunaoka\Aws\Structures\Sts\GetTrustBundles;

trait GetTrustBundlesTrait
{
    /**
     * @param GetTrustBundlesRequest $args
     * @return GetTrustBundlesResponse
     */
    public function getTrustBundles(GetTrustBundlesRequest $args)
    {
        $result = parent::getTrustBundles($args->toArray());
        return new GetTrustBundlesResponse($result->toArray());
    }
}
