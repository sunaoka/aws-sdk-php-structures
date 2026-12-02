<?php

namespace Sunaoka\Aws\Structures\Assurance\ListConnectionItems;

trait ListConnectionItemsTrait
{
    /**
     * @param ListConnectionItemsRequest $args
     * @return ListConnectionItemsResponse
     */
    public function listConnectionItems(ListConnectionItemsRequest $args)
    {
        $result = parent::listConnectionItems($args->toArray());
        return new ListConnectionItemsResponse($result->toArray());
    }
}
