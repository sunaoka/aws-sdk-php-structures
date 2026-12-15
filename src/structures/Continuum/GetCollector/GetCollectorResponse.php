<?php

namespace Sunaoka\Aws\Structures\Continuum\GetCollector;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $collectorId
 * @property string $collectorArn
 * @property 'AWS_COLLECTOR' $type
 * @property 'ACTIVE'|'PENDING_DELETION' $status
 * @property string|null $configRecorderArn
 * @property string|null $kubernetesClusterRoleArn
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property array<string, string>|null $tags
 */
class GetCollectorResponse extends Response
{
}
