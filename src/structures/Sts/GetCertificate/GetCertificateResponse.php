<?php

namespace Sunaoka\Aws\Structures\Sts\GetCertificate;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $Certificate
 * @property string|null $CertificateChain
 * @property \Aws\Api\DateTimeResult|null $NotBefore
 * @property \Aws\Api\DateTimeResult|null $NotAfter
 * @property string|null $Subject
 */
class GetCertificateResponse extends Response
{
}
