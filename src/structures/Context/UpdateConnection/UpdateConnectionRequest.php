<?php

namespace Sunaoka\Aws\Structures\Context\UpdateConnection;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $connectionId
 * @property string|null $name
 * @property Shapes\DataSourceScope|null $scope
 * @property Shapes\AccessConfig|null $accessConfig
 * @property Shapes\SyncSchedule|null $syncSchedule
 * @property Shapes\IngestionConfig $ingestionConfig
 * @property list<Shapes\GlueConnectionMapping>|null $glueConnectionMappings
 * @property bool|null $publish
 */
class UpdateConnectionRequest extends Request
{
    /**
     * @param array{
     *     connectionId: string,
     *     name?: string|null,
     *     scope?: Shapes\DataSourceScope|null,
     *     accessConfig?: Shapes\AccessConfig|null,
     *     syncSchedule?: Shapes\SyncSchedule|null,
     *     ingestionConfig: Shapes\IngestionConfig,
     *     glueConnectionMappings?: list<Shapes\GlueConnectionMapping>|null,
     *     publish?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
