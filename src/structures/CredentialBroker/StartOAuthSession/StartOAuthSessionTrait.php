<?php

namespace Sunaoka\Aws\Structures\CredentialBroker\StartOAuthSession;

trait StartOAuthSessionTrait
{
    /**
     * @param StartOAuthSessionRequest $args
     * @return StartOAuthSessionResponse
     */
    public function startOAuthSession(StartOAuthSessionRequest $args)
    {
        $result = parent::startOAuthSession($args->toArray());
        return new StartOAuthSessionResponse($result->toArray());
    }
}
