<?php

namespace App\Modules\Catalog\Domain\Entities;

class Media
{


    /**
     * PROPERTIES
     */
    private int $id;

    private string $title;

    private string $image;

    private string $category;

    private string $genre;

    private string $format;

    private int $year;

    private string $authors;

    private string $publisher;

    private string $isbn;

    /**
     * GET ID
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * GET TITLE
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * GET IMAGE
     */
    public function getImage(): string
    {
        return $this->image;
    }

    /**
     * GET CATEGORY
     */
    public function getCategory(): string
    {
        return $this->category;
    }

    /**
     * GET GENRE
     */
    public function getGenre(): string
    {
        return $this->genre;
    }

    /**
     * GET FORMAT
     */
    public function getFormat(): string
    {
        return $this->format;
    }

    /**
     * GET YEAR
     */
    public function getYear(): int
    {
        return $this->year;
    }

    /**
     * GET AUTHORS
     */
    public function getAuthors(): string
    {
        return $this->authors;
    }

    /**
     * GET PUBLISHER
     */
    public function getPublisher(): string
    {
        return $this->publisher;
    }

    /**
     * GET ISBN
     */
    public function getIsbn(): string
    {
        return $this->isbn;
    }

    /**
     * CREATE OBJECT FROM ARRAY
     */
    public static function fromArray(
        array $data
    ): self {

        $media = new self();

        $media->id =
            (int) $data['media_id'];

        $media->title =
            $data['title'];

        $media->image =
            $data['img'];

        $media->category =
            $data['category'];

        $media->genre =
            $data['genre'];

        $media->format =
            $data['format'];

        $media->year =
            (int) $data['year'];

        $media->authors =
            $data['authors'] ?? '';

        $media->publisher =
            $data['publisher'] ?? '';

        $media->isbn =
            $data['isbn'] ?? '';

        return $media;
    }
}