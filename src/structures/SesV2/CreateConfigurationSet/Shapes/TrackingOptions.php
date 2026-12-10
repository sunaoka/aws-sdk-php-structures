<?php

namespace Sunaoka\Aws\Structures\SesV2\CreateConfigurationSet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $CustomRedirectDomain
 * @property 'REQUIRE'|'REQUIRE_OPEN_ONLY'|'OPTIONAL'|null $HttpsPolicy
 * @property MessageThreading|null $MessageThreading
 */
class TrackingOptions extends Shape
{
    /**
     * @param array{
     *     CustomRedirectDomain?: string|null,
     *     HttpsPolicy?: 'REQUIRE'|'REQUIRE_OPEN_ONLY'|'OPTIONAL'|null,
     *     MessageThreading?: MessageThreading|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
