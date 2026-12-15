<?php

namespace Sunaoka\Aws\Structures\PaymentCryptographyData\TranslatePinData\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $RandomValue
 */
class IncomingZkaPekDerivationAttributes extends Shape
{
    /**
     * @param array{RandomValue: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
