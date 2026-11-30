<?php

namespace Sunaoka\Aws\Structures\Acm\UpdateMemberCertificateAuthority\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool $Enabled
 * @property string|null $OcspCustomCname
 */
class PrivateCaOcspConfiguration extends Shape
{
    /**
     * @param array{
     *     Enabled: bool,
     *     OcspCustomCname?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
