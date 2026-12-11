<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CancelIngestionJob;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $IngestionJobId
 * @property string|null $DomainName
 * @property string|null $IngestionJobName
 * @property 'CREATING'|'ACTIVE'|'COMPLETED'|'CANCELLING'|'CANCELLED'|'FAILED'|'CREATE_FAILED'|'CANCEL_FAILED'|null $Status
 */
class CancelIngestionJobResponse extends Response
{
}
