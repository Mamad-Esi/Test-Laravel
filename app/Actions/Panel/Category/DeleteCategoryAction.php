<?php

namespace App\Actions\Panel\Category;

use App\Models\Category;

class DeleteCategoryAction
{
    public function handle(Category $category): array
    {
        $category->delete();

        return [
            'category' => $category
        ];
    }
}