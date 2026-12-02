<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateControl;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string $parentControlId
 * @property string $title
 * @property string|null $description
 * @property list<Shapes\Requirement>|null $requirements
 * @property int|null $displayOrder
 * @property list<string>|null $controlIntents
 * @property 'automated-scan'|'document'|'hybrid'|null $workflowType
 */
class CreateControlRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     parentControlId: string,
     *     title: string,
     *     description?: string|null,
     *     requirements?: list<Shapes\Requirement>|null,
     *     displayOrder?: int|null,
     *     controlIntents?: list<string>|null,
     *     workflowType?: 'automated-scan'|'document'|'hybrid'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
