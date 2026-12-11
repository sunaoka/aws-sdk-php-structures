<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\UpdateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, max> $MinimalKeyLength
 * @property 'KEY_EXCHANGE'|'SIGNATURE' $KeySpec
 * @property list<string>|null $CryptoProviders
 * @property KeyUsageProperty|null $KeyUsageProperty
 * @property 'RSA'|'ECDH_P256'|'ECDH_P384'|'ECDH_P521'|null $Algorithm
 */
class PrivateKeyAttributesV4 extends Shape
{
    /**
     * @param array{
     *     MinimalKeyLength: int<1, max>,
     *     KeySpec: 'KEY_EXCHANGE'|'SIGNATURE',
     *     CryptoProviders?: list<string>|null,
     *     KeyUsageProperty?: KeyUsageProperty|null,
     *     Algorithm?: 'RSA'|'ECDH_P256'|'ECDH_P384'|'ECDH_P521'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
