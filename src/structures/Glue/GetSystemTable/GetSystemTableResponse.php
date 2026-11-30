<?php

namespace Sunaoka\Aws\Structures\Glue\GetSystemTable;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $SystemTableType
 * @property string|null $Status
 * @property string|null $TableArn
 * @property string|null $StatusDetails
 * @property Shapes\SystemTableEncryptionConfiguration|null $EncryptionConfiguration
 * @property array<string, string>|null $AdditionalConfiguration
 */
class GetSystemTableResponse extends Response
{
}
