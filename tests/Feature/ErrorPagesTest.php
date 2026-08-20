<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_404_error_page_renders(): void
    {
        $response = $this->get('/non-existent-route-for-test-404');
        $response->assertStatus(404);
        $response->assertSee('404');
        $response->assertSee('Order or Page Not Found');
    }

    public function test_all_error_views_compile(): void
    {
        $views = ['errors.404', 'errors.500', 'errors.419', 'errors.429', 'errors.503', 'errors.403'];
        
        foreach ($views as $view) {
            $rendered = view($view)->render();
            $this->assertNotEmpty($rendered, "View {$view} failed to render");
        }
    }
}
