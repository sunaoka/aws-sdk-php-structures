<?php

namespace Sunaoka\Aws\Structures\PaymentCryptographyData\GenerateMac\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ISO9797_ALGORITHM3' $Algorithm
 * @property string|null $RandomValue
 */
class MacAlgorithmZkaGenerate extends Shape
{
    /**
     * @param array{
     *     Algorithm: 'ISO9797_ALGORITHM3',
     *     RandomValue?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
