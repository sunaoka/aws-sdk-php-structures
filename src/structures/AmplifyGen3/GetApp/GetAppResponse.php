<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetApp;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $AppName
 * @property string $AppArn
 * @property Shapes\AppSourceConfig|null $SourceConfig
 * @property Shapes\AppWebConfig|null $Web
 * @property Shapes\AppBackend|null $Backend
 * @property list<Shapes\WafConfig>|null $WafConfigs
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class GetAppResponse extends Response
{
}
