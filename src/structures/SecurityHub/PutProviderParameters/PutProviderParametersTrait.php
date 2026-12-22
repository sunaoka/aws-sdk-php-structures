<?php

namespace Sunaoka\Aws\Structures\SecurityHub\PutProviderParameters;

trait PutProviderParametersTrait
{
    /**
     * @param PutProviderParametersRequest $args
     * @return PutProviderParametersResponse
     */
    public function putProviderParameters(PutProviderParametersRequest $args)
    {
        $result = parent::putProviderParameters($args->toArray());
        return new PutProviderParametersResponse($result->toArray());
    }
}
