<?php

class News
{
    private ?int $newsId = null;
    private ?string $title = null;
    private ?string $body = null;
    private ?string $image = null;
    private ?string $publishedAt = null;
    private ?string $status = null;

    public function __construct(
        ?int $newsId = null,
        ?string $title = null,
        ?string $body = null,
        ?string $image = null,
        ?string $publishedAt = null,
        ?string $status = null
    ) {
        $this->newsId = $newsId;
        $this->title = $title;
        $this->body = $body;
        $this->image = $image;
        $this->publishedAt = $publishedAt;
        $this->status = $status;
    }

    public function getNewsId(): ?int
    {
        return $this->newsId;
    }
    public function setNewsId(?int $newsId): void
    {
        $this->newsId = $newsId;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }
    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getBody(): ?string
    {
        return $this->body;
    }
    public function setBody(?string $body): void
    {
        $this->body = $body;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }
    public function setImage(?string $image): void
    {
        $this->image = $image;
    }

    public function getPublishedAt(): ?string
    {
        return $this->publishedAt;
    }
    public function setPublishedAt(?string $publishedAt): void
    {
        $this->publishedAt = $publishedAt;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }
    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }
}
