<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\SystemProject;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_home_page_renders_seeded_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Tu Marca Dev');
        $response->assertSee('Sistema de Inventario y Ventas (Ejemplo)');
        $response->assertSee('Sistemas Web a Medida');
    }

    public function test_can_create_and_delete_system_project(): void
    {
        $this->seed(DatabaseSeeder::class);
        $category = Category::query()->firstOrFail();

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

    public function test_can_update_brand_settings(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->put(route('brand.update'), [
            'brand_name' => 'Estudio Alfa Dev',
            'location_badge' => 'Caracas · Venezuela',
            'email' => 'hola@estudioalfa.com',
            'phone' => '+58 414 123 4567',
            'github_url' => 'https://github.com/estudio-alfa',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('brand_settings', [
            'brand_name' => 'Estudio Alfa Dev',
            'email' => 'hola@estudioalfa.com',
        ]);
    }

    public function test_can_submit_contact_message_and_view_inbox(): void
    {
        $this->seed(DatabaseSeeder::class);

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

        $inboxResponse = $this->get(route('messages.index'));
        $inboxResponse->assertStatus(200);
        $inboxResponse->assertSee('Comercial Los Andes');
    }
}
