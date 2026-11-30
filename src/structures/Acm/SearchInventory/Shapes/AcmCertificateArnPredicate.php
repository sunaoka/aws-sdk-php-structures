<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Value
 * @property 'CURRENT'|'ANY' $Match
 */
class AcmCertificateArnPredicate extends Shape
{
    /**
     * @param array{
     *     Value: string,
     *     Match: 'CURRENT'|'ANY'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
