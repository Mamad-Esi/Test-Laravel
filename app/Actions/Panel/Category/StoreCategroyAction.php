<?php

namespace App\Actions\Panel\Category;

use App\Models\Category;

class StoreCategroyAction
{
    public function handle(array $data): array
    {
        $category = Category::create($data);

        return [
            'category' => $category
        ];
    }
}