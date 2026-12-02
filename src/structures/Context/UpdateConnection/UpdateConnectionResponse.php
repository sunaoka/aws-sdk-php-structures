<?php

namespace Sunaoka\Aws\Structures\Context\UpdateConnection;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $arn
 * @property string $name
 * @property Shapes\DataSourceReference $dataSource
 * @property Shapes\DataSourceScope|null $scope
 * @property Shapes\AccessConfig|null $accessConfig
 * @property Shapes\SyncSchedule|null $syncSchedule
 * @property Shapes\IngestionConfig|null $ingestionConfig
 * @property list<Shapes\GlueConnectionMapping>|null $glueConnectionMappings
 * @property 'CREATING'|'ACTIVE'|'UPDATING'|'DELETING'|'FAILED' $status
 * @property Shapes\ConnectionFailure|null $failure
 * @property 'GLUE_CONNECTION_CREATED'|'GLUE_CONNECTION_VALIDATED'|'SYNC_JOB_CREATED'|null $subStatus
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class UpdateConnectionResponse extends Response
{
}
