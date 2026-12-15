<?php

namespace Sunaoka\Aws\Structures\PaymentCryptographyData\DecryptData\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'CBC' $Mode
 * @property string $RandomValue
 * @property string|null $InitializationVector
 */
class ZkaDecryptAttributes extends Shape
{
    /**
     * @param array{
     *     Mode: 'CBC',
     *     RandomValue: string,
     *     InitializationVector?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
