<?php

namespace Sunaoka\Aws\Structures\Interconnect\ListPartnerAvailabilitySearches;

trait ListPartnerAvailabilitySearchesTrait
{
    /**
     * @param ListPartnerAvailabilitySearchesRequest $args
     * @return ListPartnerAvailabilitySearchesResponse
     */
    public function listPartnerAvailabilitySearches(ListPartnerAvailabilitySearchesRequest $args)
    {
        $result = parent::listPartnerAvailabilitySearches($args->toArray());
        return new ListPartnerAvailabilitySearchesResponse($result->toArray());
    }
}
