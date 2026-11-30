<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory;

trait SearchInventoryTrait
{
    /**
     * @param SearchInventoryRequest $args
     * @return SearchInventoryResponse
     */
    public function searchInventory(SearchInventoryRequest $args)
    {
        $result = parent::searchInventory($args->toArray());
        return new SearchInventoryResponse($result->toArray());
    }
}
