<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateResourceProvider;

trait CreateResourceProviderTrait
{
    /**
     * @param CreateResourceProviderRequest $args
     * @return CreateResourceProviderResponse
     */
    public function createResourceProvider(CreateResourceProviderRequest $args)
    {
        $result = parent::createResourceProvider($args->toArray());
        return new CreateResourceProviderResponse($result->toArray());
    }
}
