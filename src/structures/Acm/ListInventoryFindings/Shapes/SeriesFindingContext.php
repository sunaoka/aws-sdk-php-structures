<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryFindings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $CertificateArn
 * @property string $AccountId
 * @property string $Region
 */
class SeriesFindingContext extends Shape
{
    /**
     * @param array{
     *     CertificateArn: string,
     *     AccountId: string,
     *     Region: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
