<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\SystemProject;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_home_page_renders_seeded_brand_and_hides_admin_controls_for_guests(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('BitacoraWeb');
        $response->assertSee('reyliandersongonzalezdiaz@gmail.com');
        $response->assertSee('Sistema de Inventario y Ventas (Ejemplo)');
        $response->assertSee('Sistemas Web a Medida');
        $response->assertDontSee('Personalizar');
        $response->assertDontSee('Publicar nuevo sistema');
    }

    public function test_guest_cannot_access_admin_routes(): void
    {
        $this->seed(DatabaseSeeder::class);
        $project = SystemProject::query()->firstOrFail();

        $this->get(route('messages.index'))->assertRedirect(route('login'));
        $this->post(route('systems.store'), [])->assertRedirect(route('login'));
        $this->delete(route('systems.destroy', $project))->assertRedirect(route('login'));
        $this->put(route('brand.update'), [])->assertRedirect(route('login'));
    }

    public function test_admin_can_login_create_and_delete_system_project(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'reyliandersongonzalezdiaz@gmail.com')->firstOrFail();
        $category = Category::query()->firstOrFail();

        $loginResponse = $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'BitacoraAdmin2026!',
        ]);
        $loginResponse->assertRedirect(route('portfolio.index'));
        $this->assertAuthenticatedAs($admin);

        $createResponse = $this->post(route('systems.store'), [
            'title' => 'Sistema Contable Pro',
            'category_id' => $category->id,
            'status' => 'En vivo',
            'description' => 'Sistema contable multimoneda para PyMEs.',
            'tags' => 'Laravel, MySQL, Tailwind CSS',
            'demo_url' => 'https://demo.ejemplo.com',
        ]);

        $createResponse->assertRedirect();
        $this->assertDatabaseHas('system_projects', [
            'title' => 'Sistema Contable Pro',
            'status' => 'En vivo',
        ]);

        $project = SystemProject::query()->where('title', 'Sistema Contable Pro')->firstOrFail();

        $deleteResponse = $this->delete(route('systems.destroy', $project));
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('system_projects', ['id' => $project->id]);
    }

    public function test_admin_can_update_brand_settings_and_invalid_github_url_is_rejected(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->firstOrFail();

        $invalidResponse = $this->actingAs($admin)->put(route('brand.update'), [
            'brand_name' => 'BitacoraWeb',
            'location_badge' => 'Caracas · Venezuela',
            'email' => 'reyliandersongonzalezdiaz@gmail.com',
            'phone' => '04244969231',
            'github_url' => 'javascript:alert(1)',
        ]);
        $invalidResponse->assertSessionHasErrors('github_url');

        $response = $this->actingAs($admin)->put(route('brand.update'), [
            'brand_name' => 'BitacoraWeb Studio',
            'location_badge' => 'Caracas · Venezuela',
            'email' => 'reyliandersongonzalezdiaz@gmail.com',
            'phone' => '04244969231',
            'github_url' => 'https://github.com/Reyli2519/PaginaWed',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('brand_settings', [
            'brand_name' => 'BitacoraWeb Studio',
            'email' => 'reyliandersongonzalezdiaz@gmail.com',
        ]);
    }

    public function test_guest_can_submit_contact_message_and_admin_can_view_inbox(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->firstOrFail();

        $response = $this->post(route('contact.store'), [
            'sender_name' => 'Comercial Los Andes',
            'sender_contact' => 'gerencia@losandes.com',
            'message' => 'Necesitamos un sistema de inventario y facturación.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'sender_name' => 'Comercial Los Andes',
            'status' => 'nuevo',
        ]);

        $inboxResponse = $this->actingAs($admin)->get(route('messages.index'));
        $inboxResponse->assertStatus(200);
        $inboxResponse->assertSee('Comercial Los Andes');
    }

    public function test_contact_honeypot_blocks_spam_bots(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('contact.store'), [
            'sender_name' => 'Spam Bot',
            'sender_contact' => 'bot@spam.example',
            'message' => 'Buy cheap links!',
            'website' => 'https://spam.example',
        ]);

        $response->assertSessionHasErrors('website');
        $this->assertDatabaseMissing('contact_messages', [
            'sender_name' => 'Spam Bot',
        ]);
    }
}
