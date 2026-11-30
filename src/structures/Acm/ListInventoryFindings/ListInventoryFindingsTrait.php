<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryFindings;

trait ListInventoryFindingsTrait
{
    /**
     * @param ListInventoryFindingsRequest $args
     * @return ListInventoryFindingsResponse
     */
    public function listInventoryFindings(ListInventoryFindingsRequest $args)
    {
        $result = parent::listInventoryFindings($args->toArray());
        return new ListInventoryFindingsResponse($result->toArray());
    }
}
