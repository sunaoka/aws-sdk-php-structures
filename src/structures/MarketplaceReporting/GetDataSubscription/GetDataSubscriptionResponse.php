<?php

namespace Sunaoka\Aws\Structures\MarketplaceReporting\GetDataSubscription;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $dataSubscriptionIdentifier
 * @property string $datasetIdentifier
 * @property 'S3' $deliveryMethod
 * @property string $s3Arn
 * @property string $kmsKeyArn
 * @property \Aws\Api\DateTimeResult $createTimestamp
 * @property \Aws\Api\DateTimeResult|null $deliveryCompleteness
 * @property 'Initiated'|'Pending'|'Created'|'Create_Failed'|'Deleted'|'Delete_Failed' $deliveryStatus
 * @property string|null $deliveryStatusMessage
 * @property \Aws\Api\DateTimeResult|null $deleteTimestamp
 */
class GetDataSubscriptionResponse extends Response
{
}
