<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_root_redirects_to_default_locale(): void
    {
        $this->get('/', ['Accept-Language' => ''])->assertRedirect('/id');
    }

    public function test_root_follows_browser_language(): void
    {
        $this->get('/', ['Accept-Language' => 'zh-CN,zh;q=0.9'])->assertRedirect('/zh');
        $this->get('/', ['Accept-Language' => 'en-US,en;q=0.9'])->assertRedirect('/en');
    }

    public function test_saved_choice_beats_browser_language(): void
    {
        $this->withCookie('locale', 'en')
            ->get('/', ['Accept-Language' => 'zh-CN'])
            ->assertRedirect('/en');
    }

    public function test_each_locale_renders_its_own_text(): void
    {
        $this->get('/id')->assertOk()->assertSee('<html lang="id">', false)->assertSee('Belanja sekarang');
        $this->get('/en')->assertOk()->assertSee('<html lang="en">', false)->assertSee('Shop now');
        $this->get('/zh')->assertOk()->assertSee('<html lang="zh-CN">', false)->assertSee('立即选购');
    }

    public function test_visiting_a_locale_remembers_it(): void
    {
        $this->get('/zh')->assertCookie('locale', 'zh')->assertSessionHas('locale', 'zh');
    }

    public function test_category_names_follow_locale(): void
    {
        $this->get('/en')->assertSee('Gemini Prompts');
        $this->get('/zh')->assertSee('Gemini 提示词');
    }

    public function test_language_switcher_keeps_the_current_page_and_query(): void
    {
        $this->get('/id/produk?kategori=game')
            ->assertOk()
            ->assertSee('href="'.url('/en/produk?kategori=game').'"', false)
            ->assertSee('href="'.url('/zh/produk?kategori=game').'"', false);
    }

    public function test_unprefixed_path_redirects_into_a_locale(): void
    {
        $this->get('/produk?kategori=game', ['Accept-Language' => 'id-ID'])->assertRedirect('/id/produk?kategori=game');
    }

    public function test_unsupported_locale_is_not_found(): void
    {
        $this->get('/fr/produk', ['Accept-Language' => 'id-ID'])->assertRedirect('/id/fr/produk');
        $this->get('/id/does-not-exist')->assertNotFound();
    }
}
