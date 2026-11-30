<?php

namespace Sunaoka\Aws\Structures\AppMonetization\ListThirdPartyCosts;

trait ListThirdPartyCostsTrait
{
    /**
     * @param ListThirdPartyCostsRequest $args
     * @return ListThirdPartyCostsResponse
     */
    public function listThirdPartyCosts(ListThirdPartyCostsRequest $args)
    {
        $result = parent::listThirdPartyCosts($args->toArray());
        return new ListThirdPartyCostsResponse($result->toArray());
    }
}
