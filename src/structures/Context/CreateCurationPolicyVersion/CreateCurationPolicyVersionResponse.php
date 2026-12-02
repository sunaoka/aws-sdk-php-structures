<?php

namespace Sunaoka\Aws\Structures\Context\CreateCurationPolicyVersion;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $arn
 * @property string $name
 * @property string|null $lastPublishedVersion
 * @property string $revisionId
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property int<1, 15552000>|null $autoRejectAfterSeconds
 * @property string|null $description
 * @property string $policyDocument
 * @property 'DRAFT'|'ACTIVE'|'DELETED' $status
 */
class CreateCurationPolicyVersionResponse extends Response
{
}
