<?php

namespace Sunaoka\Aws\Structures\Iam\UntagWorkloadIdentityProvider;

trait UntagWorkloadIdentityProviderTrait
{
    /**
     * @param UntagWorkloadIdentityProviderRequest $args
     * @return void
     */
    public function untagWorkloadIdentityProvider(UntagWorkloadIdentityProviderRequest $args)
    {
        parent::untagWorkloadIdentityProvider($args->toArray());
    }
}
