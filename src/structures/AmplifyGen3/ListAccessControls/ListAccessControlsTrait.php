<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListAccessControls;

trait ListAccessControlsTrait
{
    /**
     * @param ListAccessControlsRequest $args
     * @return ListAccessControlsResponse
     */
    public function listAccessControls(ListAccessControlsRequest $args)
    {
        $result = parent::listAccessControls($args->toArray());
        return new ListAccessControlsResponse($result->toArray());
    }
}
