<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListOmniSlos;

trait ListOmniSlosTrait
{
    /**
     * @param ListOmniSlosRequest $args
     * @return ListOmniSlosResponse
     */
    public function listOmniSlos(ListOmniSlosRequest $args)
    {
        $result = parent::listOmniSlos($args->toArray());
        return new ListOmniSlosResponse($result->toArray());
    }
}
