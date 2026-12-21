<?php

namespace Tests\Feature;

use Tests\TestCase;

class MobileHeaderTest extends TestCase
{
    public function test_public_header_keeps_brand_and_sign_in_visible_on_mobile(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('whitespace-nowrap">LivePetal', false)
            ->assertSee('font-semibold text-white transition hover:bg-white/10', false)
            ->assertSee('[scrollbar-width:none]', false)
            ->assertDontSee('<span class="truncate">LivePetal', false);
    }
}
