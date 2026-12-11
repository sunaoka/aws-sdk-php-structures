<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\UpdateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $DigitalSignature
 * @property bool|null $NonRepudiation
 * @property bool|null $KeyEncipherment
 * @property bool|null $DataEncipherment
 * @property bool|null $KeyAgreement
 */
class KeyUsageFlags extends Shape
{
    /**
     * @param array{
     *     DigitalSignature?: bool|null,
     *     NonRepudiation?: bool|null,
     *     KeyEncipherment?: bool|null,
     *     DataEncipherment?: bool|null,
     *     KeyAgreement?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
