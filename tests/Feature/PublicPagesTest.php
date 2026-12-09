<?php

namespace Tests\Feature;

use Tests\Feature\Concerns\BuildsShopData;

class PublicPagesTest extends FeatureTestCase
{
    use BuildsShopData;

    public function test_public_pages_render(): void
    {
        foreach ([
            route('home'),
            route('products.index'),
            route('promotions.index'),
            route('gallery.index'),
            route('testimonials.index'),
            route('faq.index'),
            route('contact.index'),
            route('login'),
            route('register'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_product_detail_renders_for_active_product(): void
    {
        $product = $this->makeProduct();

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee($product->name);
    }

    public function test_product_detail_returns_404_for_inactive_product(): void
    {
        $product = $this->makeProduct(null, ['is_active' => false]);

        $this->get(route('products.show', $product->slug))->assertNotFound();
    }

    public function test_catalog_can_be_filtered_by_search_term(): void
    {
        $match = $this->makeProduct(null, ['name' => 'Tumpeng Spesial']);
        $this->makeProduct(null, ['name' => 'Kue Ulang Tahun']);

        $this->get(route('products.index', ['q' => 'Tumpeng']))
            ->assertOk()
            ->assertSee($match->name)
            ->assertDontSee('Kue Ulang Tahun');
    }
}
