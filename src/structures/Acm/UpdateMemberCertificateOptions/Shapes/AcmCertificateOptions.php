<?php

namespace Sunaoka\Aws\Structures\Acm\UpdateMemberCertificateOptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED'|null $Export
 * @property 'EMAIL'|'DNS'|'HTTP'|null $ValidationMethod
 */
class AcmCertificateOptions extends Shape
{
    /**
     * @param array{
     *     Export?: 'ENABLED'|'DISABLED'|null,
     *     ValidationMethod?: 'EMAIL'|'DNS'|'HTTP'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
