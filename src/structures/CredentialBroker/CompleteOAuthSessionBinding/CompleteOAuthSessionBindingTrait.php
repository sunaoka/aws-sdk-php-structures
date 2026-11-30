<?php

namespace Sunaoka\Aws\Structures\CredentialBroker\CompleteOAuthSessionBinding;

trait CompleteOAuthSessionBindingTrait
{
    /**
     * @param CompleteOAuthSessionBindingRequest $args
     * @return CompleteOAuthSessionBindingResponse
     */
    public function completeOAuthSessionBinding(CompleteOAuthSessionBindingRequest $args)
    {
        $result = parent::completeOAuthSessionBinding($args->toArray());
        return new CompleteOAuthSessionBindingResponse($result->toArray());
    }
}
