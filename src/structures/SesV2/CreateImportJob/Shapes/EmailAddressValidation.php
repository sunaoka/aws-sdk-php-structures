<?php

namespace Sunaoka\Aws\Structures\SesV2\CreateImportJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED' $Status
 * @property 'MEDIUM'|'HIGH'|'MANAGED'|null $ConfidenceVerdictThreshold
 */
class EmailAddressValidation extends Shape
{
    /**
     * @param array{
     *     Status: 'ENABLED'|'DISABLED',
     *     ConfidenceVerdictThreshold?: 'MEDIUM'|'HIGH'|'MANAGED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
