<?php

namespace Sunaoka\Aws\Structures\PaymentCryptographyData\VerifyPinData\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $EncryptedPinBlock
 * @property 'ISO_FORMAT_0'|'ISO_FORMAT_1'|'ISO_FORMAT_3'|'ISO_FORMAT_4' $PinBlockFormat
 */
class StoredPinBlockVerification extends Shape
{
    /**
     * @param array{
     *     EncryptedPinBlock: string,
     *     PinBlockFormat: 'ISO_FORMAT_0'|'ISO_FORMAT_1'|'ISO_FORMAT_3'|'ISO_FORMAT_4'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
