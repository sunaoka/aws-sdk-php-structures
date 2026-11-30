<?php

namespace Sunaoka\Aws\Structures\BackupExternal\ListResourceProviders;

trait ListResourceProvidersTrait
{
    /**
     * @param ListResourceProvidersRequest $args
     * @return ListResourceProvidersResponse
     */
    public function listResourceProviders(ListResourceProvidersRequest $args)
    {
        $result = parent::listResourceProviders($args->toArray());
        return new ListResourceProvidersResponse($result->toArray());
    }
}
