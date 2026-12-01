<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\PutIntentDefinition\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PriceSensitivityConfig|null $PriceSensitivityConfig
 * @property WebSessionSummaryConfig|null $WebSessionSummaryConfig
 * @property UpgradeUpsellPropensityConfig|null $UpgradeUpsellPropensityConfig
 * @property LastSearchIntentConfig|null $LastSearchIntentConfig
 */
class IntentConfig extends Shape
{
    /**
     * @param array{
     *     PriceSensitivityConfig?: PriceSensitivityConfig|null,
     *     WebSessionSummaryConfig?: WebSessionSummaryConfig|null,
     *     UpgradeUpsellPropensityConfig?: UpgradeUpsellPropensityConfig|null,
     *     LastSearchIntentConfig?: LastSearchIntentConfig|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
