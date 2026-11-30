<?php

namespace Sunaoka\Aws\Structures\AppMonetization\DeleteApp;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $appId
 * @property 'ACTIVE'|'DELETED' $status
 * @property string|null $arn
 */
class DeleteAppResponse extends Response
{
}
