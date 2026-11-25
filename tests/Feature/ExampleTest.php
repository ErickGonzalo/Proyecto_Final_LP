<?php

test('home page returns a successful 200 OK response with marketplace layout and categories', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('ToyBox')
        ->assertSee('Productos');
});
