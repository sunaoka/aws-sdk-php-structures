<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListAliases;

trait ListAliasesTrait
{
    /**
     * @param ListAliasesRequest $args
     * @return ListAliasesResponse
     */
    public function listAliases(ListAliasesRequest $args)
    {
        $result = parent::listAliases($args->toArray());
        return new ListAliasesResponse($result->toArray());
    }
}
