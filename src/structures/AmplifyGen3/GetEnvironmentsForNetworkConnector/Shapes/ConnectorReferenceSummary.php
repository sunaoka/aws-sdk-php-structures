<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetEnvironmentsForNetworkConnector\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $EnvironmentName
 * @property string $EnvironmentArn
 * @property string $AppName
 * @property string $AppArn
 * @property list<'BUILD'|'COMPUTE'> $ConnectionTypes
 */
class ConnectorReferenceSummary extends Shape
{
    /**
     * @param array{
     *     EnvironmentName: string,
     *     EnvironmentArn: string,
     *     AppName: string,
     *     AppArn: string,
     *     ConnectionTypes: list<'BUILD'|'COMPUTE'>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
