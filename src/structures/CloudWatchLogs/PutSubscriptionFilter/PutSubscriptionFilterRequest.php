<?php

namespace Sunaoka\Aws\Structures\CloudWatchLogs\PutSubscriptionFilter;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $logGroupName
 * @property string $filterName
 * @property string $filterPattern
 * @property string|null $destinationArn
 * @property string|null $roleArn
 * @property 'Random'|'ByLogStream'|null $distribution
 * @property bool|null $applyOnTransformedLogs
 * @property string|null $fieldSelectionCriteria
 * @property list<string>|null $emitSystemFields
 * @property Shapes\OtlpDestinationConfiguration|null $otlpDestination
 */
class PutSubscriptionFilterRequest extends Request
{
    /**
     * @param array{
     *     logGroupName: string,
     *     filterName: string,
     *     filterPattern: string,
     *     destinationArn?: string|null,
     *     roleArn?: string|null,
     *     distribution?: 'Random'|'ByLogStream'|null,
     *     applyOnTransformedLogs?: bool|null,
     *     fieldSelectionCriteria?: string|null,
     *     emitSystemFields?: list<string>|null,
     *     otlpDestination?: Shapes\OtlpDestinationConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
