<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateReservation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $reservationId
 * @property string|null $reservationArn
 * @property \Aws\Api\DateTimeResult|null $startDate
 * @property \Aws\Api\DateTimeResult|null $endDate
 * @property int|null $capacity
 * @property ReservationOffering|null $offering
 * @property string|null $status
 */
class Reservation extends Shape
{
    /**
     * @param array{
     *     reservationId?: string|null,
     *     reservationArn?: string|null,
     *     startDate?: \Aws\Api\DateTimeResult|null,
     *     endDate?: \Aws\Api\DateTimeResult|null,
     *     capacity?: int|null,
     *     offering?: ReservationOffering|null,
     *     status?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
