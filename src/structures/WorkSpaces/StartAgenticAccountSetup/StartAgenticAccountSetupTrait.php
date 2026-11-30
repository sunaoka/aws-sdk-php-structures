<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\StartAgenticAccountSetup;

trait StartAgenticAccountSetupTrait
{
    /**
     * @param StartAgenticAccountSetupRequest $args
     * @return StartAgenticAccountSetupResponse
     */
    public function startAgenticAccountSetup(StartAgenticAccountSetupRequest $args)
    {
        $result = parent::startAgenticAccountSetup($args->toArray());
        return new StartAgenticAccountSetupResponse($result->toArray());
    }
}
