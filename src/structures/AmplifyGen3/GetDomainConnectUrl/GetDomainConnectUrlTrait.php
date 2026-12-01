<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetDomainConnectUrl;

trait GetDomainConnectUrlTrait
{
    /**
     * @param GetDomainConnectUrlRequest $args
     * @return GetDomainConnectUrlResponse
     */
    public function getDomainConnectUrl(GetDomainConnectUrlRequest $args)
    {
        $result = parent::getDomainConnectUrl($args->toArray());
        return new GetDomainConnectUrlResponse($result->toArray());
    }
}
