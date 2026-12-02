<?php

namespace Sunaoka\Aws\Structures\Assurance\GetAssessmentReportContent;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property string $exportId
 */
class GetAssessmentReportContentRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     exportId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
