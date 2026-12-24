<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CookieConsentTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_include_the_cookie_banner_and_a_way_to_reopen_it(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="cookie-banner"', false)
            ->assertSee(__('site.cookies.message'))
            ->assertSee(__('site.cookies.accept'))
            ->assertSee(__('site.cookies.essential'))
            ->assertSee(__('site.cookies.reject'))
            ->assertSee('data-cookie-choice="all"', false)
            ->assertSee('data-cookie-choice="essential"', false)
            ->assertSee('data-cookie-choice="none"', false)
            ->assertSee('data-cookie-settings', false)
            ->assertSee(route('legal.privacy'), false);

        $this->withSession(['locale' => 'si'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('සියල්ල පිළිගන්න')
            ->assertSee('අත්‍යවශ්‍ය පමණි')
            ->assertSee('සියල්ල ප්‍රතික්ෂේප කරන්න');

        $this->withSession(['locale' => 'ta'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('அனைத்தையும் ஏற்கவும்')
            ->assertSee('இன்றியமையாதவை மட்டும்')
            ->assertSee('அனைத்தையும் நிராகரிக்கவும்');
    }

    public function test_cms_login_does_not_show_the_public_cookie_banner(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertDontSee('id="cookie-banner"', false);
    }
}
