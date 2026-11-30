<?php

namespace Sunaoka\Aws\Structures\S3Tables\GetChannel;

use Sunaoka\Aws\Structures\Response;

/**
 * @property 'active'|'failing' $state
 * @property int $approximateNumberOfBufferedRows
 * @property 'kms_key_disabled'|'kms_access_denied'|'kms_key_not_found'|null $errorCode
 * @property string|null $errorMessage
 */
class GetChannelResponse extends Response
{
}
