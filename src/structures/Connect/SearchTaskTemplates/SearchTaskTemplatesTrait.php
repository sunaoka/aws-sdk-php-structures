<?php

namespace Sunaoka\Aws\Structures\Connect\SearchTaskTemplates;

trait SearchTaskTemplatesTrait
{
    /**
     * @param SearchTaskTemplatesRequest $args
     * @return SearchTaskTemplatesResponse
     */
    public function searchTaskTemplates(SearchTaskTemplatesRequest $args)
    {
        $result = parent::searchTaskTemplates($args->toArray());
        return new SearchTaskTemplatesResponse($result->toArray());
    }
}
