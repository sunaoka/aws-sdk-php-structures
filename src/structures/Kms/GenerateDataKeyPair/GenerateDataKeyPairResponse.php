<?php

namespace Sunaoka\Aws\Structures\Kms\GenerateDataKeyPair;

use Sunaoka\Aws\Structures\Response;

/**
 * @property \Psr\Http\Message\StreamInterface $PrivateKeyCiphertextBlob
 * @property \Psr\Http\Message\StreamInterface $PrivateKeyPlaintext
 * @property \Psr\Http\Message\StreamInterface $PublicKey
 * @property string|null $KeyId
 * @property 'RSA_2048'|'RSA_3072'|'RSA_4096'|'ECC_NIST_P256'|'ECC_NIST_P384'|'ECC_NIST_P521'|'ECC_SECG_P256K1'|'SM2'|'ECC_NIST_EDWARDS25519'|'ML_KEM_512'|'ML_KEM_768'|'ML_KEM_1024'|'ML_DSA_44'|'ML_DSA_65'|'ML_DSA_87'|null $KeyPairSpec
 * @property \Psr\Http\Message\StreamInterface $CiphertextForRecipient
 * @property string|null $KeyMaterialId
 */
class GenerateDataKeyPairResponse extends Response
{
}
