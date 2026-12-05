<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Unit;
use Database\Seeders\CatalogBaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
});

it('seeds the brand, units, and category tree with images', function () {
    $this->seed(CatalogBaseSeeder::class);

    $brand = Brand::query()->firstOrFail();

    expect(Brand::query()->count())->toBe(1)
        ->and($brand->slug)->toBe('kaercher')
        ->and($brand->logo_path)->toBe('brands/o6KiZyzRqnVeStPdVixe5Ueh271pbsN2kQ7hzC58.png')
        ->and(Unit::query()->count())->toBe(14)
        ->and(Unit::query()->where('code', 'PCS')->value('cxml_uom'))->toBe('EA')
        ->and(Category::query()->count())->toBe(41)
        ->and(Category::query()->whereNull('parent_id')->count())->toBe(14);

    Storage::disk('public')->assertExists($brand->logo_path);
    Storage::disk('public')->assertExists('categories/vacuums/dry-vacuum-cleaners.jpg');
});

it('links child categories to their parents', function () {
    $this->seed(CatalogBaseSeeder::class);

    $child = Category::query()->where('slug', 'dry-vacuum-cleaners')->firstOrFail();
    $root = Category::query()->where('slug', 'vacuums')->firstOrFail();

    expect($child->parent_id)->toBe($root->id)
        ->and($child->unspsc)->toBe('47121602')
        ->and($child->logo_path)->toBe('categories/vacuums/dry-vacuum-cleaners.jpg')
        ->and($root->children()->count())->toBe(5);
});

it('is idempotent when seeded repeatedly', function () {
    $this->seed(CatalogBaseSeeder::class);
    $this->seed(CatalogBaseSeeder::class);

    expect(Brand::query()->count())->toBe(1)
        ->and(Unit::query()->count())->toBe(14)
        ->and(Category::query()->count())->toBe(41);
});
