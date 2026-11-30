<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceProvider;

trait GetResourceProviderTrait
{
    /**
     * @param GetResourceProviderRequest $args
     * @return GetResourceProviderResponse
     */
    public function getResourceProvider(GetResourceProviderRequest $args)
    {
        $result = parent::getResourceProvider($args->toArray());
        return new GetResourceProviderResponse($result->toArray());
    }
}
