<?php

namespace PlanetaDelEste\ApiGoodNews\Classes\Resource\Article;

use PlanetaDelEste\ApiToolbox\Classes\Resource\ResourceCollection;

/**
 * Class ArticleIndexCollection
 */
class ArticleIndexCollection extends ResourceCollection
{
    public $collects = ArticleShowResource::class;

    public function toArray($request)
    {
        return $this->collection;
    }
}
