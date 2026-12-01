<?php

namespace Sunaoka\Aws\Structures\LakeFormation\AnalyzeAccess\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DataLakePrincipal|null $Principal
 * @property ResourceShape|null $Resource
 * @property string|null $PolicyName
 * @property string|null $IssuingSource
 * @property Condition|null $Condition
 */
class RLSContribution extends Shape
{
    /**
     * @param array{
     *     Principal?: DataLakePrincipal|null,
     *     Resource?: ResourceShape|null,
     *     PolicyName?: string|null,
     *     IssuingSource?: string|null,
     *     Condition?: Condition|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
