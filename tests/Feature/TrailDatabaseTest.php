<?php

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('seeds a coherent trail and vegan catalogue without duplicates on rerun', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    $this->assertDatabaseCount('categories', 4);
    $this->assertDatabaseCount('tags', 12);
    $this->assertDatabaseCount('posts', 12);
    $this->assertDatabaseCount('products', 12);
    $this->assertDatabaseCount('post_tag', 24);
    $this->assertDatabaseCount('users', 1);
    $this->assertDatabaseHas('posts', ['title' => 'Recette Chili Sin Carne']);
    $this->assertDatabaseHas('products', ['name' => 'Gourde isotherme 750ml', 'price' => 24.90]);

    foreach (DB::table('post_tag')->get() as $link) {
        $this->assertDatabaseHas('posts', ['id' => $link->post_id]);
        $this->assertDatabaseHas('tags', ['id' => $link->tag_id]);
    }

    foreach (['posts', 'products'] as $table) {
        foreach (DB::table($table)->get() as $record) {
            $this->assertDatabaseHas('categories', ['id' => $record->category_id]);
        }
    }
});

it('cascades category deletion to products as specified by the SQL dump', function () {
    $this->seed(DatabaseSeeder::class);
    $categoryId = DB::table('categories')->where('name', 'Vegan Style')->sole()->id;

    DB::table('categories')->where('id', $categoryId)->delete();

    $this->assertDatabaseMissing('products', ['category_id' => $categoryId]);
    $this->assertDatabaseHas('products', ['name' => 'Sac à dos 40L Trailwood']);
});

it('can roll back and recreate the five domain tables', function () {
    $this->artisan('migrate:rollback', ['--step' => 5])->assertSuccessful();
    $this->artisan('migrate')->assertSuccessful();

    $this->seed(DatabaseSeeder::class);

    $this->assertDatabaseCount('posts', 12);
    $this->assertDatabaseCount('post_tag', 24);
});
