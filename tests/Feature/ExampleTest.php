<?php

test('the root path redirects guests to the dashboard flow', function () {
    $this->get('/')
        ->assertRedirect('/dashboard');
});
