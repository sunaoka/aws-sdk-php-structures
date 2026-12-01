<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetAlias;

trait GetAliasTrait
{
    /**
     * @param GetAliasRequest $args
     * @return GetAliasResponse
     */
    public function getAlias(GetAliasRequest $args)
    {
        $result = parent::getAlias($args->toArray());
        return new GetAliasResponse($result->toArray());
    }
}
