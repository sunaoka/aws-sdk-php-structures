<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\UpdateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, max> $MinimalKeyLength
 * @property 'KEY_EXCHANGE'|'SIGNATURE' $KeySpec
 * @property list<string>|null $CryptoProviders
 */
class PrivateKeyAttributesV2 extends Shape
{
    /**
     * @param array{
     *     MinimalKeyLength: int<1, max>,
     *     KeySpec: 'KEY_EXCHANGE'|'SIGNATURE',
     *     CryptoProviders?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
