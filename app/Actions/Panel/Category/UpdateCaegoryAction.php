<?php

namespace App\Actions\Panel\Category;

use App\Models\Category;

class UpdateCaegoryAction
{
    public function handle(array $data, Category $category): array
    {
        $category->name = $data['name'];
        $category->save();

        return [
            'category' => $category
        ];
    }
}