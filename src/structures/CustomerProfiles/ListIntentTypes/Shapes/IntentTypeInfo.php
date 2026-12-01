<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\ListIntentTypes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'PRICE_SENSITIVITY'|'WEB_SESSION_SUMMARY'|'UPGRADE_UPSELL_PROPENSITY'|'LAST_SEARCH_INTENT' $IntentType
 * @property string $Description
 */
class IntentTypeInfo extends Shape
{
    /**
     * @param array{
     *     IntentType: 'PRICE_SENSITIVITY'|'WEB_SESSION_SUMMARY'|'UPGRADE_UPSELL_PROPENSITY'|'LAST_SEARCH_INTENT',
     *     Description: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
