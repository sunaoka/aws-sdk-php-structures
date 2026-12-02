<?php

namespace Sunaoka\Aws\Structures\Assurance\ListTaskHistory;

trait ListTaskHistoryTrait
{
    /**
     * @param ListTaskHistoryRequest $args
     * @return ListTaskHistoryResponse
     */
    public function listTaskHistory(ListTaskHistoryRequest $args)
    {
        $result = parent::listTaskHistory($args->toArray());
        return new ListTaskHistoryResponse($result->toArray());
    }
}
