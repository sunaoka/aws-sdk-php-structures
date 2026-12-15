<?php

namespace Sunaoka\Aws\Structures\PaymentCryptographyData\EncryptData;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $KeyArn
 * @property string|null $KeyCheckValue
 * @property string $CipherText
 * @property string|null $RandomValue
 */
class EncryptDataResponse extends Response
{
}
