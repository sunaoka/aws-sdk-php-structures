<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutIntelligenceConfiguration;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $accountId
 * @property bool|null $intelligenceEnabled
 * @property string|null $kmsKeyArn
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property list<Shapes\IntelligenceNotificationTargetEntry>|null $notificationTargets
 * @property list<Shapes\AutoInvestigationEntry>|null $autoInvestigations
 */
class PutIntelligenceConfigurationResponse extends Response
{
}
