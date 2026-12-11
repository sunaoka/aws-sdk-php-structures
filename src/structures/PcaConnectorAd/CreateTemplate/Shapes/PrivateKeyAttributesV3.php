<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\CreateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, max> $MinimalKeyLength
 * @property 'KEY_EXCHANGE'|'SIGNATURE' $KeySpec
 * @property list<string>|null $CryptoProviders
 * @property KeyUsageProperty $KeyUsageProperty
 * @property 'RSA'|'ECDH_P256'|'ECDH_P384'|'ECDH_P521' $Algorithm
 */
class PrivateKeyAttributesV3 extends Shape
{
    /**
     * @param array{
     *     MinimalKeyLength: int<1, max>,
     *     KeySpec: 'KEY_EXCHANGE'|'SIGNATURE',
     *     CryptoProviders?: list<string>|null,
     *     KeyUsageProperty: KeyUsageProperty,
     *     Algorithm: 'RSA'|'ECDH_P256'|'ECDH_P384'|'ECDH_P521'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
