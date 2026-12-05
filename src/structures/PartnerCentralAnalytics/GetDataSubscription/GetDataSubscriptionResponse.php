<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAnalytics\GetDataSubscription;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $dataSubscriptionIdentifier
 * @property string $catalog
 * @property string $datasetName
 * @property 'S3' $deliveryMethod
 * @property string $s3Arn
 * @property string $kmsKeyArn
 * @property \Aws\Api\DateTimeResult $createTimestamp
 * @property \Aws\Api\DateTimeResult|null $deliveryCompleteness
 * @property 'Initiated'|'Pending'|'Created'|'Create_Failed'|'Deleted'|'Delete_Failed' $deliveryStatus
 * @property string|null $deliveryStatusMessage
 * @property \Aws\Api\DateTimeResult|null $deleteTimestamp
 * @property 'ACTIVE'|'INITIAL_DELIVERY'|'DELAYED'|'ACTION_NEEDED'|'CANCELLED'|null $deliveryState
 * @property \Aws\Api\DateTimeResult|null $deliveredThrough
 * @property \Aws\Api\DateTimeResult|null $lastDeliveryTime
 * @property string|null $deliveryStateMessage
 * @property Shapes\InitialDeliveryProgress|null $initialDeliveryProgress
 */
class GetDataSubscriptionResponse extends Response
{
}
