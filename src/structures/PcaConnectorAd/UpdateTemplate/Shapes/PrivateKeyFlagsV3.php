<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\UpdateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $ExportableKey
 * @property bool|null $StrongKeyProtectionRequired
 * @property bool|null $RequireAlternateSignatureAlgorithm
 * @property 'WINDOWS_SERVER_2008'|'WINDOWS_SERVER_2008_R2'|'WINDOWS_SERVER_2012'|'WINDOWS_SERVER_2012_R2'|'WINDOWS_SERVER_2016' $ClientVersion
 */
class PrivateKeyFlagsV3 extends Shape
{
    /**
     * @param array{
     *     ExportableKey?: bool|null,
     *     StrongKeyProtectionRequired?: bool|null,
     *     RequireAlternateSignatureAlgorithm?: bool|null,
     *     ClientVersion: 'WINDOWS_SERVER_2008'|'WINDOWS_SERVER_2008_R2'|'WINDOWS_SERVER_2012'|'WINDOWS_SERVER_2012_R2'|'WINDOWS_SERVER_2016'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
