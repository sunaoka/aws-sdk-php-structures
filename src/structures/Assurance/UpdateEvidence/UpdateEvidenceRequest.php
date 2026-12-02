<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdateEvidence;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property string $evidenceId
 * @property string|null $title
 * @property string|null $description
 * @property list<Shapes\ControlReference>|null $addControlReferenceLinks
 * @property list<Shapes\ControlReference>|null $removeControlReferenceLinks
 * @property 'AUTO'|'MANUAL'|'DISABLED'|null $linkMode
 */
class UpdateEvidenceRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     evidenceId: string,
     *     title?: string|null,
     *     description?: string|null,
     *     addControlReferenceLinks?: list<Shapes\ControlReference>|null,
     *     removeControlReferenceLinks?: list<Shapes\ControlReference>|null,
     *     linkMode?: 'AUTO'|'MANUAL'|'DISABLED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
