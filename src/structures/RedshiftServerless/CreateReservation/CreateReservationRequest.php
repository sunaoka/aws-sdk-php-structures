<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateReservation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property int $capacity
 * @property string $offeringId
 * @property string|null $clientToken
 */
class CreateReservationRequest extends Request
{
    /**
     * @param array{
     *     capacity: int,
     *     offeringId: string,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
