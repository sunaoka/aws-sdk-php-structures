<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateOneTimeCheckoutSession;

trait CreateOneTimeCheckoutSessionTrait
{
    /**
     * @param CreateOneTimeCheckoutSessionRequest $args
     * @return CreateOneTimeCheckoutSessionResponse
     */
    public function createOneTimeCheckoutSession(CreateOneTimeCheckoutSessionRequest $args)
    {
        $result = parent::createOneTimeCheckoutSession($args->toArray());
        return new CreateOneTimeCheckoutSessionResponse($result->toArray());
    }
}
