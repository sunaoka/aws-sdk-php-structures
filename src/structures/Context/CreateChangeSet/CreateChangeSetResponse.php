<?php

namespace Sunaoka\Aws\Structures\Context\CreateChangeSet;

use Sunaoka\Aws\Structures\Response;

/**
 * @property 'DRAFT'|'PENDING'|'AUTHORIZED'|'SUPPRESSED'|'PUBLISHED'|'FAILED' $status
 * @property 'ACL_RESTRICTED'|'NO_ACL'|null $accessControl
 * @property string $id
 */
class CreateChangeSetResponse extends Response
{
}
