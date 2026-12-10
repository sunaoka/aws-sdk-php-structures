<?php

namespace Sunaoka\Aws\Structures\DataZone\RevokeSubscription;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $createdBy
 * @property string|null $updatedBy
 * @property string $domainId
 * @property 'APPROVED'|'REVOKED'|'CANCELLED' $status
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property Shapes\SubscribedPrincipal $subscribedPrincipal
 * @property Shapes\SubscribedListing $subscribedListing
 * @property string|null $subscriptionRequestId
 * @property bool|null $retainPermissions
 * @property Shapes\SubscribedLocation|null $defaultSubscribedLocation
 */
class RevokeSubscriptionResponse extends Response
{
}
