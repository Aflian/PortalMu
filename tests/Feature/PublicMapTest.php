<?php

use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('renders the database-backed AUM map, category icons and accessible information dialog', function () {
    $this->get(route('public.map'))
        ->assertOk()
        ->assertSee('peta-aum', false)
        ->assertSee('geojsonUrl = "\\/peta-aum\\/geojson"', false)
        ->assertSee('integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="', false)
        ->assertSee('data-category-filter=""', false)
        ->assertSee('id="aum-list"', false)
        ->assertSee('id="aum-info"', false)
        ->assertSee('id="dialog-close"', false)
        ->assertSee('dialog.showModal()', false)
        ->assertSee('prefers-reduced-motion: reduce', false)
        ->assertSee('const markerIcons =', false)
        ->assertSee("masjid: '<path", false)
        ->assertSee("sekolah: '<path", false)
        ->assertSee("klinik: '<path", false)
        ->assertSee("panti: '<circle", false)
        ->assertDontSee('Masjid Taqwa Muhammadiyah Bangkinang')
        ->assertDontSee('lh3.googleusercontent.com');
});
