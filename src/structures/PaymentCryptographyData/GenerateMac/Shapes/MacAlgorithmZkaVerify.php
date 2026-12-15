<?php

namespace Sunaoka\Aws\Structures\PaymentCryptographyData\GenerateMac\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ISO9797_ALGORITHM3' $Algorithm
 * @property string $RandomValue
 */
class MacAlgorithmZkaVerify extends Shape
{
    /**
     * @param array{
     *     Algorithm: 'ISO9797_ALGORITHM3',
     *     RandomValue: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
