<?php

test('the legal page renders terms of service and privacy notice', function () {
    $response = $this->get(route('legal'));

    $response->assertSuccessful()
        ->assertSee('Terms of Service')
        ->assertSee('Privacy Notice')
        ->assertSee('Data Privacy Act of 2012')
        ->assertDontSee('multi-tenant');
});

test('the login page links to the terms and privacy notice sections', function () {
    $response = $this->get(route('login'));

    $response->assertSuccessful()
        ->assertSee(route('legal') . '#terms', false)
        ->assertSee(route('legal') . '#privacy', false);
});
