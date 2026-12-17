<?php

namespace Sunaoka\Aws\Structures\SesV2\CreateDnsSetupUrl;

trait CreateDnsSetupUrlTrait
{
    /**
     * @param CreateDnsSetupUrlRequest $args
     * @return CreateDnsSetupUrlResponse
     */
    public function createDnsSetupUrl(CreateDnsSetupUrlRequest $args)
    {
        $result = parent::createDnsSetupUrl($args->toArray());
        return new CreateDnsSetupUrlResponse($result->toArray());
    }
}
