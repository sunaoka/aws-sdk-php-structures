<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetActivationCredentials;

trait GetActivationCredentialsTrait
{
    /**
     * @param GetActivationCredentialsRequest $args
     * @return GetActivationCredentialsResponse
     */
    public function getActivationCredentials(GetActivationCredentialsRequest $args)
    {
        $result = parent::getActivationCredentials($args->toArray());
        return new GetActivationCredentialsResponse($result->toArray());
    }
}
