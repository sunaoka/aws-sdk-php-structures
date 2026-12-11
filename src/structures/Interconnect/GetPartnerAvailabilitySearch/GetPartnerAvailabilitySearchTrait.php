<?php

namespace Sunaoka\Aws\Structures\Interconnect\GetPartnerAvailabilitySearch;

trait GetPartnerAvailabilitySearchTrait
{
    /**
     * @param GetPartnerAvailabilitySearchRequest $args
     * @return GetPartnerAvailabilitySearchResponse
     */
    public function getPartnerAvailabilitySearch(GetPartnerAvailabilitySearchRequest $args)
    {
        $result = parent::getPartnerAvailabilitySearch($args->toArray());
        return new GetPartnerAvailabilitySearchResponse($result->toArray());
    }
}
