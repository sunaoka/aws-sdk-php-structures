<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieve;

trait AgenticRetrieveTrait
{
    /**
     * @param AgenticRetrieveRequest $args
     * @return AgenticRetrieveResponse
     */
    public function agenticRetrieve(AgenticRetrieveRequest $args)
    {
        $result = parent::agenticRetrieve($args->toArray());
        return new AgenticRetrieveResponse($result->toArray());
    }
}
