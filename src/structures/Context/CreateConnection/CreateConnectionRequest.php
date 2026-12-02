<?php

namespace Sunaoka\Aws\Structures\Context\CreateConnection;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $clientToken
 * @property string $name
 * @property Shapes\DataSourceReference $dataSource
 * @property Shapes\DataSourceScope|null $scope
 * @property Shapes\AccessConfig|null $accessConfig
 * @property Shapes\SyncSchedule|null $syncSchedule
 * @property Shapes\IngestionConfig $ingestionConfig
 * @property list<Shapes\GlueConnectionMapping>|null $glueConnectionMappings
 * @property bool|null $publish
 * @property list<string>|null $acknowledgements
 * @property array<string, string>|null $tags
 */
class CreateConnectionRequest extends Request
{
    /**
     * @param array{
     *     clientToken?: string|null,
     *     name: string,
     *     dataSource: Shapes\DataSourceReference,
     *     scope?: Shapes\DataSourceScope|null,
     *     accessConfig?: Shapes\AccessConfig|null,
     *     syncSchedule?: Shapes\SyncSchedule|null,
     *     ingestionConfig: Shapes\IngestionConfig,
     *     glueConnectionMappings?: list<Shapes\GlueConnectionMapping>|null,
     *     publish?: bool|null,
     *     acknowledgements?: list<string>|null,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
