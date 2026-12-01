<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\BatchGetIntentForProfile;

trait BatchGetIntentForProfileTrait
{
    /**
     * @param BatchGetIntentForProfileRequest $args
     * @return BatchGetIntentForProfileResponse
     */
    public function batchGetIntentForProfile(BatchGetIntentForProfileRequest $args)
    {
        $result = parent::batchGetIntentForProfile($args->toArray());
        return new BatchGetIntentForProfileResponse($result->toArray());
    }
}
