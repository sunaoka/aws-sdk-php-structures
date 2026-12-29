<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListProfiles\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $issuerUrl
 * @property string|null $clientId
 * @property string|null $scimEndpoint
 * @property 'ADMIN'|'JUST_IN_TIME'|null $subscriptionStartType
 * @property string|null $jitSubscriptionRoleArn
 */
class ExternalIdentityDetails extends Shape
{
    /**
     * @param array{
     *     issuerUrl?: string|null,
     *     clientId?: string|null,
     *     scimEndpoint?: string|null,
     *     subscriptionStartType?: 'ADMIN'|'JUST_IN_TIME'|null,
     *     jitSubscriptionRoleArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
