<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\DeleteIngestionStream;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $IngestionStreamId
 * @property string|null $DomainName
 * @property string|null $IngestionStreamName
 * @property 'CREATING'|'ACTIVE'|'DELETING'|'DELETED'|'CREATE_FAILED'|'DELETE_FAILED'|null $Status
 */
class DeleteIngestionStreamResponse extends Response
{
}
