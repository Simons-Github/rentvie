<?php

it('renders imprint and privacy pages', function () {
    $this->get(route('legal.imprint'))
        ->assertOk()
        ->assertSee(__('legal.imprint_heading'))
        ->assertSee(__('legal.imprint_no_offer'))
        ->assertSee(config('rentvie.operator_email'));

    $this->get(route('legal.privacy'))
        ->assertOk()
        ->assertSee(__('legal.privacy_heading'))
        ->assertSee(__('legal.privacy_documents'));
});

it('links legal pages from the footer', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(route('legal.imprint'), false)
        ->assertSee(route('legal.privacy'), false)
        ->assertSee(__('nav.imprint'))
        ->assertSee(__('nav.privacy'));
});
