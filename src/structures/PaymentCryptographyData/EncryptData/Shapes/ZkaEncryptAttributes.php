<?php

namespace Sunaoka\Aws\Structures\PaymentCryptographyData\EncryptData\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'CBC' $Mode
 * @property string|null $RandomValue
 * @property string|null $InitializationVector
 */
class ZkaEncryptAttributes extends Shape
{
    /**
     * @param array{
     *     Mode: 'CBC',
     *     RandomValue?: string|null,
     *     InitializationVector?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
