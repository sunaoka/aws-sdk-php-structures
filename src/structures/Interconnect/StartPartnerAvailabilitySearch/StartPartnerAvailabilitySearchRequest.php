<?php

namespace Sunaoka\Aws\Structures\Interconnect\StartPartnerAvailabilitySearch;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\Address $address
 * @property string|null $bandwidth
 * @property string|null $clientToken
 */
class StartPartnerAvailabilitySearchRequest extends Request
{
    /**
     * @param array{
     *     address: Shapes\Address,
     *     bandwidth?: string|null,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
