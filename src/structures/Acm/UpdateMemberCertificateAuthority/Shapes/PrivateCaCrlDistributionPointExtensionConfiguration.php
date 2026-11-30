<?php

namespace Sunaoka\Aws\Structures\Acm\UpdateMemberCertificateAuthority\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool $OmitExtension
 */
class PrivateCaCrlDistributionPointExtensionConfiguration extends Shape
{
    /**
     * @param array{OmitExtension: bool} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
