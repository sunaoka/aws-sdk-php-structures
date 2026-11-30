<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryUsages\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $CertificateArn
 */
class AgentAutomationDetail extends Shape
{
    /**
     * @param array{CertificateArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
