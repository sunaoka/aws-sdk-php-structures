<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $nonAwsCostsNote
 * @property string|null $valueBasis
 * @property string|null $expectedUsersBasis
 * @property array<string, 'ESTIMATE'|'MEASURED'>|null $usageSources
 * @property array<string, string>|null $customerTypeDescriptions
 */
class RequestContext extends Shape
{
    /**
     * @param array{
     *     nonAwsCostsNote?: string|null,
     *     valueBasis?: string|null,
     *     expectedUsersBasis?: string|null,
     *     usageSources?: array<string, 'ESTIMATE'|'MEASURED'>|null,
     *     customerTypeDescriptions?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
