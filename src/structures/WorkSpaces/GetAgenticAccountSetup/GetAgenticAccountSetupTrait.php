<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\GetAgenticAccountSetup;

trait GetAgenticAccountSetupTrait
{
    /**
     * @param GetAgenticAccountSetupRequest $args
     * @return GetAgenticAccountSetupResponse
     */
    public function getAgenticAccountSetup(GetAgenticAccountSetupRequest $args)
    {
        $result = parent::getAgenticAccountSetup($args->toArray());
        return new GetAgenticAccountSetupResponse($result->toArray());
    }
}
