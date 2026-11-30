<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryUsages;

trait ListInventoryUsagesTrait
{
    /**
     * @param ListInventoryUsagesRequest $args
     * @return ListInventoryUsagesResponse
     */
    public function listInventoryUsages(ListInventoryUsagesRequest $args)
    {
        $result = parent::listInventoryUsages($args->toArray());
        return new ListInventoryUsagesResponse($result->toArray());
    }
}
