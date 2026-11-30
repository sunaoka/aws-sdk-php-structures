<?php

namespace Sunaoka\Aws\Structures\BackupExternal\DeleteResourceProvider;

trait DeleteResourceProviderTrait
{
    /**
     * @param DeleteResourceProviderRequest $args
     * @return DeleteResourceProviderResponse
     */
    public function deleteResourceProvider(DeleteResourceProviderRequest $args)
    {
        $result = parent::deleteResourceProvider($args->toArray());
        return new DeleteResourceProviderResponse($result->toArray());
    }
}
