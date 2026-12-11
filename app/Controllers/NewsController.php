<?php

class NewsController
{
    private $newsRepository;

    public function __construct($newsRepository)
    {
        $this->newsRepository = $newsRepository;
    }

    public function index($newsId)
    {
        $news = $this->newsRepository->getNewsById($newsId);

        if (!$news) {
            http_response_code(404);
            exit("News article not found.");
        }

        return [
            'news' => $news
        ];
    }
}
