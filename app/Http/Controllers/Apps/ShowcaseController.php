<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\BrandSetting;
use App\Models\ContactMessage;
use App\Services\BcvRateService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShowcaseController extends Controller
{
    public function __construct(private readonly BcvRateService $bcvRateService)
    {
    }

    public function menuDigital(Request $request): View
    {
        $brand = BrandSetting::current();
        $bcvInfo = $this->bcvRateService->getOfficialRate();
        $exchangeRate = (float) ($bcvInfo['rate'] ?? BcvRateService::FALLBACK_RATE);
        $unreadMessagesCount = auth()->check()
            ? ContactMessage::query()->where('status', 'nuevo')->count()
            : 0;

        $customLocal = trim((string) $request->query('local', ''));
        $restaurantName = $customLocal !== '' ? mb_substr($customLocal, 0, 60) : 'Sabor Urbano';

        $customWaDigits = preg_replace('/\D+/', '', (string) $request->query('wa', ''));
        if ($customWaDigits && str_starts_with($customWaDigits, '0')) {
            $customWaDigits = '58' . substr($customWaDigits, 1);
        }
        $orderWhatsappBase = ($customWaDigits && strlen($customWaDigits) >= 10)
            ? 'https://wa.me/' . $customWaDigits
            : ($brand->whatsapp_href ?: 'https://wa.me/584244969231');

        $menuItems = [
            ['id' => 1, 'category' => 'Hamburguesas', 'name' => 'Smash Doble Cheddar', 'desc' => 'Doble carne 100% res, queso cheddar fundido, tocineta crocante y salsa de la casa en pan brioche.', 'price' => 8.50, 'badge' => 'Más pedida', 'image' => 'images/showcases/menu-burger.jpg'],
            ['id' => 2, 'category' => 'Hamburguesas', 'name' => 'Crispy Chicken Deluxe', 'desc' => 'Pechuga de pollo extra crujiente, lechuga fresca, pepinillos y mayonesa de ajo tostado.', 'price' => 7.50, 'badge' => null, 'image' => 'images/showcases/menu-burger.jpg'],
            ['id' => 3, 'category' => 'Pizzas', 'name' => 'Pepperoni Artesanal (32cm)', 'desc' => 'Masa madre fermentada 24h, salsa napolitana, mozzarella fior di latte y doble pepperoni.', 'price' => 12.00, 'badge' => 'Chef', 'image' => 'images/showcases/menu-pizza.jpg'],
            ['id' => 4, 'category' => 'Pizzas', 'name' => 'Cuatro Quesos & Albahaca', 'desc' => 'Mozzarella, parmesano, queso azul y provolone con toque de aceite de oliva.', 'price' => 13.50, 'badge' => null, 'image' => 'images/showcases/menu-pizza.jpg'],
            ['id' => 5, 'category' => 'Entradas', 'name' => 'Papas Trufadas con Queso', 'desc' => 'Porción grande de papas fritas artesanales con crema de cheddar y tocineta picada.', 'price' => 5.00, 'badge' => 'Para compartir', 'image' => 'images/showcases/menu-fries.jpg'],
            ['id' => 6, 'category' => 'Bebidas', 'name' => 'Limonada con Hierbabuena', 'desc' => 'Refrescante limonada natural recién exprimida con hojas de hierbabuena y hielo frappe.', 'price' => 3.00, 'badge' => null, 'image' => 'images/showcases/menu-drink.jpg'],
            ['id' => 7, 'category' => 'Bebidas', 'name' => 'Malteada de Oreo & Vainilla', 'desc' => 'Helado cremoso de vainilla batido con galletas Oreo y crema chantilly.', 'price' => 4.50, 'badge' => null, 'image' => 'images/showcases/menu-drink.jpg'],
            ['id' => 8, 'category' => 'Postres', 'name' => 'Brownie Tibio con Helado', 'desc' => 'Brownie de chocolate oscuro 70% acompañado de bola de helado y sirope caliente.', 'price' => 5.50, 'badge' => 'Nuevo', 'image' => 'images/showcases/menu-brownie.jpg'],
        ];

        return view('showcases.menu-digital', compact(
            'brand',
            'bcvInfo',
            'exchangeRate',
            'menuItems',
            'restaurantName',
            'orderWhatsappBase',
            'unreadMessagesCount'
        ));
    }

    public function catalogoVirtual(): View
    {
        $brand = BrandSetting::current();
        $bcvInfo = $this->bcvRateService->getOfficialRate();
        $exchangeRate = (float) ($bcvInfo['rate'] ?? BcvRateService::FALLBACK_RATE);
        $unreadMessagesCount = auth()->check()
            ? ContactMessage::query()->where('status', 'nuevo')->count()
            : 0;

        $products = [
            ['id' => 1, 'sku' => 'MN-101', 'category' => 'Calzado', 'name' => 'Sneakers Urban Runner', 'desc' => 'Suela ultraligera, tejido transpirable y diseño ergonómico para uso diario.', 'price' => 48.00, 'variants' => ['39', '40', '41', '42', '43'], 'badge' => 'Top ventas'],
            ['id' => 2, 'sku' => 'MN-102', 'category' => 'Calzado', 'name' => 'Botines Casual Cuero', 'desc' => 'Acabado premium resistente al agua con plantilla acolchada.', 'price' => 62.00, 'variants' => ['38', '39', '40', '41'], 'badge' => null],
            ['id' => 3, 'sku' => 'MN-201', 'category' => 'Ropa', 'name' => 'Chaqueta Bomber Minimal', 'desc' => 'Corte moderno repelente al agua con bolsillos internos con cierre.', 'price' => 39.00, 'variants' => ['S', 'M', 'L', 'XL'], 'badge' => 'Nuevo'],
            ['id' => 4, 'sku' => 'MN-202', 'category' => 'Ropa', 'name' => 'Franela Oversize Algodón', 'desc' => 'Algodón peruano 240g de alta densidad, costuras reforzadas.', 'price' => 18.00, 'variants' => ['S', 'M', 'L', 'XL'], 'badge' => null],
            ['id' => 5, 'sku' => 'MN-301', 'category' => 'Accesorios', 'name' => 'Reloj Cronógrafo Acero', 'desc' => 'Caja de acero inoxidable, cristal mineral y resistencia al agua 5 ATM.', 'price' => 54.00, 'variants' => ['Negro', 'Plata', 'Azul'], 'badge' => 'Edición limitada'],
            ['id' => 6, 'sku' => 'MN-302', 'category' => 'Accesorios', 'name' => 'Lentes de Sol Polarizados', 'desc' => 'Protección UV400 con marco liviano y estuche rígido incluido.', 'price' => 22.00, 'variants' => ['Negro Mate', 'Carey'], 'badge' => null],
        ];

        return view('showcases.catalogo-virtual', compact(
            'brand',
            'bcvInfo',
            'exchangeRate',
            'products',
            'unreadMessagesCount'
        ));
    }

    public function webPyme(): View
    {
        $brand = BrandSetting::current();
        $unreadMessagesCount = auth()->check()
            ? ContactMessage::query()->where('status', 'nuevo')->count()
            : 0;

        return view('showcases.web-pyme', compact('brand', 'unreadMessagesCount'));
    }

    /**
     * Vista previa privada (no listada ni indexada) para presentación comercial.
     */
    public function previewHorno28(): View
    {
        $brand = BrandSetting::current();
        $bcvInfo = $this->bcvRateService->getOfficialRate();
        $exchangeRate = (float) ($bcvInfo['rate'] ?? BcvRateService::FALLBACK_RATE);

        $menuItems = [
            ['id' => 1, 'category' => 'Tortas', 'name' => 'Torta Tres Leches Artesanal', 'desc' => 'Bizcocho esponjoso bañado en mezcla de tres leches, merengue suave y toque de canela.', 'price' => 4.50, 'badge' => 'Favorita', 'image' => 'images/previews/horno28-tresleches.jpg'],
            ['id' => 2, 'category' => 'Tortas', 'name' => 'Torta de Chocolate 70% Fudge', 'desc' => 'Capas húmedas de cacao oscuro rellenas y cubiertas con ganache brillante de chocolate.', 'price' => 5.00, 'badge' => 'Más pedida', 'image' => 'images/previews/horno28-chocolate.jpg'],
            ['id' => 3, 'category' => 'Tortas', 'name' => 'Red Velvet con Queso Crema', 'desc' => 'Suave bizcocho aterciopelado con frosting artesanal de queso crema y vainilla.', 'price' => 4.80, 'badge' => null, 'image' => 'images/previews/horno28-tresleches.jpg'],
            ['id' => 4, 'category' => 'Por Encargo', 'name' => 'Torta Entera Chocolate Premium (1kg)', 'desc' => 'Ideal para cumpleaños y celebraciones. Incluye dedicatoria personalizada.', 'price' => 28.00, 'badge' => 'Por encargo', 'image' => 'images/previews/horno28-chocolate.jpg'],
            ['id' => 5, 'category' => 'Cafés', 'name' => 'Capuchino Artesanal', 'desc' => 'Espresso doble de tueste medio con leche vaporizada cremosa y arte latte.', 'price' => 3.00, 'badge' => 'Especialidad', 'image' => 'images/previews/horno28-cappuccino.jpg'],
            ['id' => 6, 'category' => 'Cafés', 'name' => 'Latte Vainilla / Caramelo', 'desc' => 'Café recién molido con leche sedosa y sirope artesanal (disponible frío o caliente).', 'price' => 3.50, 'badge' => null, 'image' => 'images/previews/horno28-cappuccino.jpg'],
            ['id' => 7, 'category' => 'Bollería', 'name' => 'Croissant de Mantequilla', 'desc' => 'Horneado cada mañana, hojaldre dorado y crujiente con mantequilla pura.', 'price' => 2.80, 'badge' => 'Recién horneado', 'image' => 'images/previews/horno28-croissant.jpg'],
            ['id' => 8, 'category' => 'Bollería', 'name' => 'Rol de Canela Glaseado', 'desc' => 'Masa brioche suave con relleno de canela aromática y glaseado tibio de vainilla.', 'price' => 3.20, 'badge' => null, 'image' => 'images/previews/horno28-croissant.jpg'],
        ];

        return view('previews.horno28', compact('brand', 'bcvInfo', 'exchangeRate', 'menuItems'));
    }
}
