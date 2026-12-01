<?php

namespace Sunaoka\Aws\Structures\LakeFormation\AnalyzeAccess\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Key
 * @property string|null $Value
 * @property 'IAM'|'IDP'|null $ProviderType
 */
class ContextAttribute extends Shape
{
    /**
     * @param array{
     *     Key?: string|null,
     *     Value?: string|null,
     *     ProviderType?: 'IAM'|'IDP'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
