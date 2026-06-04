<?php

namespace App\Modules\Catalog\Presentation\Views;

class ItemView
{
    public static function render(array $item): string
    {
        $id = (int)($item['media_id'] ?? 0);

        $img = htmlspecialchars(
            $item['img'] ?? '',
            ENT_QUOTES,
            'UTF-8'
        );

        $title = htmlspecialchars(
            $item['title'] ?? '',
            ENT_QUOTES,
            'UTF-8'
        );

        $category = htmlspecialchars(
            $item['category'] ?? '',
            ENT_QUOTES,
            'UTF-8'
        );

        return "
            <li>
                <a href='" . BASE_URL . "/Public/index.php?page=details&id={$id}'>
                    <img src='" . BASE_URL . "/{$img}' alt='{$title}'>
                    <h3>{$title}</h3>
                    <p>{$category}</p>
                </a>
            </li>
        ";
    }
}