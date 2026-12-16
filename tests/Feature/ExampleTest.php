<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('unknown pages return the custom not found view with a 404 status', function () {
    $this->get('/page-inexistante-test')
        ->assertNotFound()
        ->assertViewIs('pages.not_found');
});
