<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        $admin = User::updateOrCreate(
            ['email' => 'admin@kstore.com'],
            ['name' => 'KStore Admin', 'password' => Hash::make('admin123'), 'email_verified_at' => now()]
        );
        $admin->assignRole($adminRole);

        User::factory(12)->create()->each(fn (User $user) => $user->assignRole($customerRole));

        $categories = collect([
            ['Computadores', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=1200&q=85'],
            ['Celulares', 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=1200&q=85'],
            ['Tablets', 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&w=1200&q=85'],
            ['Smartwatch', 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1200&q=85'],
            ['Consolas', 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?auto=format&fit=crop&w=1200&q=85'],
            ['Camaras', 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=85'],
            ['Monitores', 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=1200&q=85'],
            ['Audio', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&q=85'],
            ['Drones', 'https://images.unsplash.com/photo-1507582020474-9a35b7d455d9?auto=format&fit=crop&w=1200&q=85'],
            ['Accesorios Gaming', 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?auto=format&fit=crop&w=1200&q=85'],
        ])->mapWithKeys(function ($item, $index) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($item[0])],
                ['name' => $item[0], 'image' => $item[1], 'description' => 'Tecnologia premium seleccionada para rendimiento, diseno y productividad.', 'sort_order' => $index]
            );

            return [$item[0] => $category];
        });

        $imagePool = [
            'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=1400&q=88',
            'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1400&q=88',
            'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?auto=format&fit=crop&w=1400&q=88',
            'https://images.unsplash.com/photo-1603791440384-56cd371ee9a7?auto=format&fit=crop&w=1400&q=88',
            'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?auto=format&fit=crop&w=1400&q=88',
            'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=1400&q=88',
            'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=1400&q=88',
            'https://images.unsplash.com/photo-1507582020474-9a35b7d455d9?auto=format&fit=crop&w=1400&q=88',
        ];

        $products = [
            ['Computadores','MacBook Pro M3 Max',15196000,13996000], ['Computadores','Dell XPS 16 OLED',11596000,10396000], ['Computadores','Asus ROG Zephyrus G16',10796000,9596000], ['Computadores','Lenovo ThinkPad X1 Carbon',8796000,7996000],
            ['Celulares','iPhone 15 Pro Max',5996000,5516000], ['Celulares','Samsung Galaxy S24 Ultra',5596000,4996000], ['Celulares','Google Pixel 8 Pro',3996000,3596000], ['Celulares','Xiaomi 14 Ultra',4396000,3956000],
            ['Tablets','iPad Pro M4 13',5196000,4796000], ['Tablets','Samsung Galaxy Tab S9 Ultra',4796000,4196000], ['Tablets','Microsoft Surface Pro 10',5596000,4996000], ['Tablets','Lenovo Tab Extreme',3996000,3516000],
            ['Smartwatch','Apple Watch Ultra 2',3196000,2956000], ['Smartwatch','Samsung Galaxy Watch 6 Classic',1716000,1476000], ['Smartwatch','Garmin Fenix 7 Pro',3596000,3316000], ['Smartwatch','Huawei Watch GT 4 Pro',1596000,1396000],
            ['Consolas','PlayStation 5 Slim',2196000,1996000], ['Consolas','Xbox Series X 1TB',2116000,1916000], ['Consolas','Nintendo Switch OLED',1396000,1276000], ['Consolas','Steam Deck OLED',2596000,2396000],
            ['Camaras','Sony Alpha A7 IV',9996000,9196000], ['Camaras','Canon EOS R6 Mark II',9996000,8996000], ['Camaras','GoPro Hero 12 Black',1596000,1396000], ['Camaras','Fujifilm X-T5',7596000,6996000],
            ['Monitores','Apple Studio Display 27',6396000,5996000], ['Monitores','Samsung Odyssey OLED G9',7196000,6396000], ['Monitores','LG UltraFine 5K',5196000,4596000], ['Monitores','Dell UltraSharp 32 4K',3996000,3596000],
            ['Audio','AirPods Pro USB-C',996000,876000], ['Audio','Sony WH-1000XM5',1596000,1396000], ['Audio','Bose QuietComfort Ultra',1716000,1556000], ['Audio','Sonos Era 300',1796000,1596000],
            ['Drones','DJI Mini 4 Pro Fly More',4396000,3996000], ['Drones','DJI Air 3',6196000,5596000], ['Drones','Autel EVO Lite Plus',4996000,4396000], ['Drones','DJI Avata 2',4796000,4396000],
            ['Accesorios Gaming','Razer BlackWidow V4 Pro',916000,796000], ['Accesorios Gaming','Logitech G Pro X Superlight 2',636000,556000], ['Accesorios Gaming','Elgato Stream Deck MK.2',596000,516000], ['Accesorios Gaming','SteelSeries Arctis Nova Pro',1396000,1196000],
        ];

        foreach ($products as $index => [$categoryName, $name, $price, $discount]) {
            $product = Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categories[$categoryName]->id,
                    'name' => $name,
                    'sku' => 'KS-' . str_pad((string) ($index + 1), 5, '0', STR_PAD_LEFT),
                    'short_description' => 'Equipo premium con alto rendimiento, garantia oficial y entrega rapida.',
                    'description' => 'Producto tecnologico de gama alta seleccionado por KStore para usuarios que buscan potencia, diseno refinado, conectividad moderna y una experiencia confiable desde el primer dia.',
                    'price' => $price,
                    'discount_price' => $discount,
                    'stock' => fake()->numberBetween(8, 80),
                    'rating' => fake()->randomFloat(1, 4.4, 5),
                    'reviews_count' => fake()->numberBetween(12, 420),
                    'specifications' => ['Procesador' => 'Chip premium de ultima generacion', 'Pantalla' => 'Alta resolucion', 'Garantia' => '12 meses oficial', 'Envio' => 'Gratis a ciudades principales'],
                    'is_featured' => $index < 12,
                    'is_active' => true,
                    'published_at' => now()->subDays(fake()->numberBetween(1, 80)),
                ]
            );

            foreach ([0, 1, 2] as $imageIndex) {
                $product->images()->updateOrCreate(
                    ['sort_order' => $imageIndex],
                    ['url' => $imagePool[($index + $imageIndex) % count($imagePool)], 'alt' => $name, 'is_primary' => $imageIndex === 0]
                );
            }
        }

        Coupon::updateOrCreate(['code' => 'KSTORE10'], ['type' => 'percentage', 'value' => 10, 'minimum_amount' => 800000, 'usage_limit' => 500, 'starts_at' => now()->subDay(), 'expires_at' => now()->addMonths(6), 'is_active' => true]);
        Coupon::updateOrCreate(['code' => 'PREMIUM50'], ['type' => 'fixed', 'value' => 200000, 'minimum_amount' => 2000000, 'usage_limit' => 200, 'starts_at' => now()->subDay(), 'expires_at' => now()->addMonths(3), 'is_active' => true]);
    }
}
