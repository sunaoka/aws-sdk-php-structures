<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\BatchGetIntentForProfile\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'PRICE_SENSITIVITY'|'WEB_SESSION_SUMMARY'|'UPGRADE_UPSELL_PROPENSITY'|'LAST_SEARCH_INTENT' $IntentType
 * @property string|null $Summary
 * @property string|null $Value
 */
class IntentResult extends Shape
{
    /**
     * @param array{
     *     IntentType: 'PRICE_SENSITIVITY'|'WEB_SESSION_SUMMARY'|'UPGRADE_UPSELL_PROPENSITY'|'LAST_SEARCH_INTENT',
     *     Summary?: string|null,
     *     Value?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
