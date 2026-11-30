<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\SubmitFeedback;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $text
 */
class SubmitFeedbackRequest extends Request
{
    /**
     * @param array{text: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
