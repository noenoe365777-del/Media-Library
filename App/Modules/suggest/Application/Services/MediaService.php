<?php

namespace App\Modules\suggest\Application\Services;

use App\Modules\Catalog\Domain\Entities\Media;
use App\Modules\Catalog\Presentation\Views\Catalog;

class MediaService
{
    public function __construct(
        private MediaRepository $repository
    ) {}

    /**
     * GET DETAILS
     */
    public function details(
        int $id
    ): ?Media {

        return $this->repository
            ->find($id);
    }
}