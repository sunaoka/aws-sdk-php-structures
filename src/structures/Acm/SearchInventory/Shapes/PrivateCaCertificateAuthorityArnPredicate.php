<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Value
 * @property 'ISSUED_BY'|'CA_CERTIFICATE' $Relationship
 */
class PrivateCaCertificateAuthorityArnPredicate extends Shape
{
    /**
     * @param array{
     *     Value: string,
     *     Relationship: 'ISSUED_BY'|'CA_CERTIFICATE'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
