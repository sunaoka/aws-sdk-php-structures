<?php

namespace Sunaoka\Aws\Structures\Interconnect\GetPartnerAvailabilitySearch;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $searchIdentifier
 */
class GetPartnerAvailabilitySearchRequest extends Request
{
    /**
     * @param array{searchIdentifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
