<?php

namespace Tests\Feature;

use App\Models\BookingService;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\PosProduct;
use App\Models\PricingPlan;
use App\Models\SystemProject;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake([
            've.dolarapi.com/*' => Http::response(['promedio' => 932.09], 200),
        ]);
    }

    public function test_portfolio_home_page_renders_seeded_brand_and_hides_admin_controls_for_guests(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('BitacoraWeb');
        $response->assertSee('bitacoraweb02@gmail.com');
        $response->assertSee('04244969231');
        $response->assertSee('https://wa.me/584244969231');
        $response->assertSee('BitacoraPOS · Inventario y Ventas Multimoneda');
        $response->assertDontSee('(Ejemplo)');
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
        $this->put(route('systems.update', $project), [])->assertRedirect(route('login'));
        $this->delete(route('systems.destroy', $project))->assertRedirect(route('login'));
        $this->put(route('brand.update'), [])->assertRedirect(route('login'));
    }

    public function test_admin_can_login_create_update_and_delete_system_project(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'bitacoraweb02@gmail.com')->firstOrFail();
        $admin->update(['password' => Hash::make('test-secret-password')]);
        $category = Category::query()->firstOrFail();

        $loginResponse = $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'test-secret-password',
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
        $project = SystemProject::query()->where('title', 'Sistema Contable Pro')->firstOrFail();

        $updateResponse = $this->put(route('systems.update', $project), [
            'title' => 'Sistema Contable Pro v2',
            'category_id' => $category->id,
            'status' => 'Open Source',
            'description' => 'Versión actualizada con reportes fiscales.',
            'tags' => 'Laravel, PostgreSQL',
            'demo_url' => 'https://demo2.ejemplo.com',
        ]);

        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('system_projects', [
            'id' => $project->id,
            'title' => 'Sistema Contable Pro v2',
            'status' => 'Open Source',
        ]);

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
            'email' => 'bitacoraweb02@gmail.com',
            'phone' => '04244969231',
            'github_url' => 'javascript:alert(1)',
        ]);
        $invalidResponse->assertSessionHasErrorsIn('brandSettings', 'github_url');

        $response = $this->actingAs($admin)->put(route('brand.update'), [
            'brand_name' => 'BitacoraWeb Studio',
            'location_badge' => 'Caracas · Venezuela',
            'hero_title' => 'Software profesional a la medida.',
            'hero_subtitle' => 'Construimos plataformas web rápidas y seguras.',
            'email' => 'bitacoraweb02@gmail.com',
            'phone' => '04244969231',
            'github_url' => 'https://github.com/Reyli2519/PaginaWed',
            'footer_note' => 'Hecho con pasión en Venezuela',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('brand_settings', [
            'brand_name' => 'BitacoraWeb Studio',
            'hero_title' => 'Software profesional a la medida.',
            'footer_note' => 'Hecho con pasión en Venezuela',
        ]);
    }

    public function test_guest_can_submit_contact_message_and_admin_can_filter_and_reply(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->firstOrFail();

        $response = $this->post(route('contact.store'), [
            'sender_name' => 'Comercial Los Andes',
            'sender_email' => 'gerencia@losandes.com',
            'country_code' => '+58',
            'sender_phone' => '04244969231',
            'message' => 'Necesitamos un sistema de inventario y facturación.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'sender_name' => 'Comercial Los Andes',
            'sender_email' => 'gerencia@losandes.com',
            'country_code' => '+58',
            'sender_phone' => '4244969231',
        ]);

        ContactMessage::query()->create([
            'sender_name' => 'Farmacia Central',
            'sender_email' => 'info@farmaciacentral.com',
            'country_code' => '+58',
            'sender_phone' => '4141234567',
            'sender_contact' => 'info@farmaciacentral.com · +58 4141234567',
            'message' => 'Quiero cotizar el sistema POS.',
            'status' => 'respondido',
        ]);

        $inboxAll = $this->actingAs($admin)->get(route('messages.index'));
        $inboxAll->assertStatus(200);
        $inboxAll->assertSee('Comercial Los Andes');
        $inboxAll->assertSee('mailto:gerencia@losandes.com');
        $inboxAll->assertSee('https://wa.me/584244969231');
        $inboxAll->assertSee('https://wa.me/584141234567');

        $inboxFiltered = $this->actingAs($admin)->get(route('messages.index', ['status' => 'respondido']));
        $inboxFiltered->assertStatus(200);
        $inboxFiltered->assertSee('Farmacia Central');
        $inboxFiltered->assertDontSee('Comercial Los Andes');
    }

    public function test_contact_form_validates_email_country_code_and_phone(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('contact.store'), [
            'sender_name' => 'A',
            'sender_email' => 'correo-invalido',
            'country_code' => '+58',
            'sender_phone' => '12345',
            'message' => 'Corto',
        ]);

        $response->assertSessionHasErrors(['sender_name', 'sender_email', 'sender_phone', 'message']);

        $badVePhone = $this->post(route('contact.store'), [
            'sender_name' => 'Carlos Perez',
            'sender_email' => 'carlos@ejemplo.com',
            'country_code' => '+58',
            'sender_phone' => '9991234567',
            'message' => 'Necesito un sistema de gestión para mi negocio.',
        ]);

        $badVePhone->assertSessionHasErrors('sender_phone');
    }

    public function test_contact_honeypot_blocks_spam_bots(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('contact.store'), [
            'sender_name' => 'Spam Bot',
            'sender_email' => 'bot@spam.example',
            'country_code' => '+1',
            'sender_phone' => '3055551234',
            'message' => 'Buy cheap links for your website right now!',
            'website' => 'https://spam.example',
        ]);

        $response->assertSessionHasErrors('website');
        $this->assertDatabaseMissing('contact_messages', [
            'sender_name' => 'Spam Bot',
        ]);
    }

    public function test_public_system_detail_page_renders_seo_and_whatsapp_cta(): void
    {
        $this->seed(DatabaseSeeder::class);
        $project = SystemProject::query()->firstOrFail();

        $response = $this->get(route('systems.show', $project->slug));

        $response->assertStatus(200);
        $response->assertSee($project->title);
        $response->assertSee('og:title', false);
        $response->assertSee('SoftwareApplication', false);
        $response->assertSee('https://wa.me/584244969231', false);

        $project->update(['is_published' => false]);
        $this->get(route('systems.show', $project->slug))->assertNotFound();
    }

    public function test_sitemap_xml_lists_home_and_published_systems(): void
    {
        $this->seed(DatabaseSeeder::class);
        $project = SystemProject::query()->firstOrFail();

        $response = $this->get(route('sitemap'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee(route('portfolio.index'), false);
        $response->assertSee(route('systems.show', $project->slug), false);
    }

    public function test_pos_demo_renders_and_processes_sale_with_stock_deduction(): void
    {
        $this->seed(DatabaseSeeder::class);
        Http::fake([
            've.dolarapi.com/*' => Http::response(['promedio' => 932.09], 200),
        ]);

        $this->get(route('demos.pos.index'))
            ->assertStatus(200)
            ->assertSee('BitacoraPOS · Inventario y Ventas Multimoneda');

        $product = PosProduct::query()->where('sku', 'TEC-001')->firstOrFail();
        $initialStock = $product->stock;

        $saleResponse = $this->post(route('demos.pos.sales.store'), [
            'customer_name' => 'Cliente Prueba',
            'payment_method' => 'Pago Móvil Bs',
            'exchange_rate' => 60.00,
            'cart_json' => json_encode([['id' => $product->id, 'qty' => 2]]),
        ]);

        $saleResponse->assertRedirect(route('demos.pos.index'));
        $this->assertEquals($initialStock - 2, $product->fresh()->stock);
        $this->assertDatabaseHas('pos_sales', [
            'customer_name' => 'Cliente Prueba',
            'payment_method' => 'Pago Móvil Bs',
            'total_usd' => 29.00,
            'total_bs' => 1740.00,
        ]);
    }

    public function test_agendapro_creates_appointment_and_prevents_double_booking(): void
    {
        $this->seed(DatabaseSeeder::class);
        $service = BookingService::query()->firstOrFail();
        $date = now()->addDays(5)->toDateString();

        $this->get(route('apps.bookings.index'))
            ->assertStatus(200)
            ->assertSee('AgendaPro · Portal de Citas y Reservas');

        $payload = [
            'booking_service_id' => $service->id,
            'customer_name' => 'Mariana Castillo',
            'customer_email' => 'mariana@correo.com',
            'customer_phone' => '+58 4241112233',
            'appointment_date' => $date,
            'appointment_time' => '10:00',
        ];

        $this->post(route('apps.bookings.appointments.store'), $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('appointments', [
            'customer_name' => 'Mariana Castillo',
            'appointment_time' => '10:00',
        ]);

        // Intentar reservar el mismo horario debe fallar
        $this->post(route('apps.bookings.appointments.store'), $payload)
            ->assertSessionHasErrors('appointment_time');
    }

    public function test_notifydocs_api_issues_and_returns_json_receipt(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('apps.receipts.index'))
            ->assertStatus(200)
            ->assertSee('NotifyDocs API · Comprobantes y Alertas');

        $apiResponse = $this->postJson(route('api.receipts.store'), [
            'customer_name' => 'Tech Solutions C.A.',
            'customer_email' => 'pagos@techsolutions.ve',
            'customer_phone' => '+58 4244969231',
            'currency' => 'USD',
            'tax_rate' => 16,
            'notification_channel' => 'both',
            'items' => [
                ['description' => 'Desarrollo Web Laravel', 'qty' => 1, 'unit_price' => 500],
            ],
        ]);

        $apiResponse->assertStatus(201)
            ->assertJsonPath('status', 'created')
            ->assertJsonPath('data.total', 580);

        $receiptNumber = $apiResponse->json('data.receipt_number');

        $this->getJson(route('api.receipts.show', $receiptNumber))
            ->assertStatus(200)
            ->assertJsonPath('data.receipt_number', $receiptNumber);
    }

    public function test_bcv_rate_api_fetches_and_caches_official_rate(): void
    {
        Cache::flush();
        Http::fake([
            've.dolarapi.com/*' => Http::response([
                'moneda' => 'USD',
                'fuente' => 'oficial',
                'promedio' => 932.0864,
                'fechaActualizacion' => '2026-12-02T00:00:00-04:00',
            ], 200),
        ]);

        $response = $this->getJson(route('api.bcv.rate'));

        $response->assertStatus(200)
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('data.rate', 932.09)
            ->assertJsonPath('data.is_live', true);
    }

    public function test_showcase_pages_for_small_businesses_render_successfully(): void
    {
        $this->seed(DatabaseSeeder::class);
        Http::fake([
            've.dolarapi.com/*' => Http::response(['promedio' => 932.09], 200),
        ]);

        $this->get(route('showcases.menu'))
            ->assertStatus(200)
            ->assertSee('Sabor Urbano');

        $this->get(route('showcases.menu', ['local' => 'Burger House Valencia']))
            ->assertStatus(200)
            ->assertSee('Burger House Valencia');

        $this->get(route('showcases.catalog'))
            ->assertStatus(200)
            ->assertSee('ModaNova');

        $this->get(route('showcases.pyme'))
            ->assertStatus(200)
            ->assertSee('Clínica Dental');
    }

    public function test_security_headers_and_destructive_route_protection_and_password_change(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'bitacoraweb02@gmail.com')->firstOrFail();
        $product = PosProduct::query()->firstOrFail();

        // Cabeceras HTTP de seguridad
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Invitados no pueden eliminar productos ni acceder a /admin/seguridad
        $this->delete(route('demos.pos.products.destroy', $product))->assertRedirect(route('login'));
        $this->get(route('admin.security'))->assertRedirect(route('login'));

        // Admin puede abrir seguridad y cambiar contraseña con validación de contraseña actual
        $this->actingAs($admin)->get(route('admin.security'))->assertStatus(200);

        $this->actingAs($admin)->put(route('admin.password.update'), [
            'current_password' => 'WrongPassword123',
            'password' => 'NuevaClaveSegura2026',
            'password_confirmation' => 'NuevaClaveSegura2026',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($admin)->put(route('admin.password.update'), [
            'current_password' => 'BitacoraAdmin2026!',
            'password' => 'NuevaClaveSegura2026',
            'password_confirmation' => 'NuevaClaveSegura2026',
        ])->assertRedirect(route('admin.security'));
    }

    public function test_admin_can_manage_pricing_plans_and_guests_are_blocked(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'bitacoraweb02@gmail.com')->firstOrFail();
        $plan = PricingPlan::query()->where('name', 'Menú Digital QR')->firstOrFail();

        $this->get(route('admin.plans.index'))->assertRedirect(route('login'));
        $this->put(route('admin.plans.update', $plan), [])->assertRedirect(route('login'));

        $this->actingAs($admin)->get(route('admin.plans.index'))
            ->assertStatus(200)
            ->assertSee('Menú Digital QR');

        $this->actingAs($admin)->put(route('admin.plans.update', $plan), [
            'name' => 'Menú Digital QR Pro',
            'tag' => 'Restaurantes',
            'price_usd' => 45,
            'price_label' => 'A medida',
            'description' => 'Carta digital con QR y pedidos directos.',
            'features_text' => "Fotos HD\nTasa BCV en vivo",
            'cta_text' => 'Pedir Menú Pro',
            'is_featured' => 0,
            'is_active' => 1,
            'sort_order' => 1,
        ])->assertRedirect(route('admin.plans.index'));

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Menú Digital QR Pro')
            ->assertSee('$45');
    }
}
