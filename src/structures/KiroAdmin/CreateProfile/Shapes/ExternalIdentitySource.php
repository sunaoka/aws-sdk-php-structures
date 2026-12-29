<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\CreateProfile\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $issuerUrl
 * @property string $clientId
 * @property 'ADMIN'|'JUST_IN_TIME'|null $subscriptionStartType
 * @property string|null $jitSubscriptionRoleArn
 * @property OIDCClaimKeys|null $oidcClaimKeys
 */
class ExternalIdentitySource extends Shape
{
    /**
     * @param array{
     *     issuerUrl: string,
     *     clientId: string,
     *     subscriptionStartType?: 'ADMIN'|'JUST_IN_TIME'|null,
     *     jitSubscriptionRoleArn?: string|null,
     *     oidcClaimKeys?: OIDCClaimKeys|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
