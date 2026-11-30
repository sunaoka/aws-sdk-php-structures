<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\GetLookupData;

trait GetLookupDataTrait
{
    /**
     * @param GetLookupDataRequest $args
     * @return GetLookupDataResponse
     */
    public function getLookupData(GetLookupDataRequest $args)
    {
        $result = parent::getLookupData($args->toArray());
        return new GetLookupDataResponse($result->toArray());
    }
}
