<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateResourceProvider;

trait UpdateResourceProviderTrait
{
    /**
     * @param UpdateResourceProviderRequest $args
     * @return UpdateResourceProviderResponse
     */
    public function updateResourceProvider(UpdateResourceProviderRequest $args)
    {
        $result = parent::updateResourceProvider($args->toArray());
        return new UpdateResourceProviderResponse($result->toArray());
    }
}
