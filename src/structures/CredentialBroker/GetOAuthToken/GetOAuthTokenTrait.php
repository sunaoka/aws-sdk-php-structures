<?php

namespace Sunaoka\Aws\Structures\CredentialBroker\GetOAuthToken;

trait GetOAuthTokenTrait
{
    /**
     * @param GetOAuthTokenRequest $args
     * @return GetOAuthTokenResponse
     */
    public function getOAuthToken(GetOAuthTokenRequest $args)
    {
        $result = parent::getOAuthToken($args->toArray());
        return new GetOAuthTokenResponse($result->toArray());
    }
}
