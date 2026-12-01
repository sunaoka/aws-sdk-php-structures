<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\BatchGetIntentForProfile\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'PRICE_SENSITIVITY'|'WEB_SESSION_SUMMARY'|'UPGRADE_UPSELL_PROPENSITY'|'LAST_SEARCH_INTENT' $IntentType
 * @property 'INSUFFICIENT_DATA'|'INTENT_NOT_ENABLED'|'INTERNAL_SERVER_ERROR' $Code
 * @property string|null $Message
 */
class IntentError extends Shape
{
    /**
     * @param array{
     *     IntentType: 'PRICE_SENSITIVITY'|'WEB_SESSION_SUMMARY'|'UPGRADE_UPSELL_PROPENSITY'|'LAST_SEARCH_INTENT',
     *     Code: 'INSUFFICIENT_DATA'|'INTENT_NOT_ENABLED'|'INTERNAL_SERVER_ERROR',
     *     Message?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
