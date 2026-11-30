<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Issuer
 * @property string $SerialNumber
 * @property \Aws\Api\DateTimeResult $NotBefore
 * @property \Aws\Api\DateTimeResult $NotAfter
 * @property list<string> $SubjectAlternativeNames
 * @property 'RSA_1024'|'RSA_2048'|'RSA_3072'|'RSA_4096'|'EC_prime256v1'|'EC_secp384r1'|'EC_secp521r1'|'ED25519'|'ED448'|'OTHER' $KeyAlgorithm
 * @property 'AMAZON_ISSUED'|'PRIVATE_CA_ISSUED'|'IMPORTED'|'EXTERNAL'|'PRIVATE_CA_DIRECT' $IssuanceType
 * @property string|null $SignatureAlgorithm
 * @property int<1, max>|null $KeySizeBits
 */
class InventoryX509Details extends Shape
{
    /**
     * @param array{
     *     Issuer: string,
     *     SerialNumber: string,
     *     NotBefore: \Aws\Api\DateTimeResult,
     *     NotAfter: \Aws\Api\DateTimeResult,
     *     SubjectAlternativeNames: list<string>,
     *     KeyAlgorithm: 'RSA_1024'|'RSA_2048'|'RSA_3072'|'RSA_4096'|'EC_prime256v1'|'EC_secp384r1'|'EC_secp521r1'|'ED25519'|'ED448'|'OTHER',
     *     IssuanceType: 'AMAZON_ISSUED'|'PRIVATE_CA_ISSUED'|'IMPORTED'|'EXTERNAL'|'PRIVATE_CA_DIRECT',
     *     SignatureAlgorithm?: string|null,
     *     KeySizeBits?: int<1, max>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
