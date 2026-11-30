<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdatePlan\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AppQuota|null $flat
 * @property AppTieredQuota|null $tiered
 */
class AppQuotaConfig extends Shape
{
    /**
     * @param array{
     *     flat?: AppQuota|null,
     *     tiered?: AppTieredQuota|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
