<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\RevokeApiKey;

trait RevokeApiKeyTrait
{
    /**
     * @param RevokeApiKeyRequest $args
     * @return RevokeApiKeyResponse
     */
    public function revokeApiKey(RevokeApiKeyRequest $args)
    {
        $result = parent::revokeApiKey($args->toArray());
        return new RevokeApiKeyResponse($result->toArray());
    }
}
