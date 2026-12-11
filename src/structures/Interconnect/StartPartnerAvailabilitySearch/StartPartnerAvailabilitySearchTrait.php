<?php

namespace Sunaoka\Aws\Structures\Interconnect\StartPartnerAvailabilitySearch;

trait StartPartnerAvailabilitySearchTrait
{
    /**
     * @param StartPartnerAvailabilitySearchRequest $args
     * @return StartPartnerAvailabilitySearchResponse
     */
    public function startPartnerAvailabilitySearch(StartPartnerAvailabilitySearchRequest $args)
    {
        $result = parent::startPartnerAvailabilitySearch($args->toArray());
        return new StartPartnerAvailabilitySearchResponse($result->toArray());
    }
}
