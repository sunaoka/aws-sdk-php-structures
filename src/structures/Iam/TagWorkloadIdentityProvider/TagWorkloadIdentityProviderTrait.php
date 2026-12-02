<?php

namespace Sunaoka\Aws\Structures\Iam\TagWorkloadIdentityProvider;

trait TagWorkloadIdentityProviderTrait
{
    /**
     * @param TagWorkloadIdentityProviderRequest $args
     * @return void
     */
    public function tagWorkloadIdentityProvider(TagWorkloadIdentityProviderRequest $args)
    {
        parent::tagWorkloadIdentityProvider($args->toArray());
    }
}
