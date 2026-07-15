<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Nasi Box Signature' => [
                ['Nasi Ayam Lada Hitam', 'Nasi putih, ayam lada hitam, tumis kangkung, kerupuk, sambal', 28000],
                ['Nasi Rendang Sapi', 'Nasi putih, rendang sapi empuk, sayur lodeh, kerupuk', 32000],
                ['Nasi Salmon Teriyaki', 'Nasi putih, salmon panggang saus teriyaki, tumis brokoli', 38000],
                ['Nasi Ayam Bakar Madu', 'Nasi putih, ayam bakar bumbu madu, capcay, sambal terasi', 27000],
                ['Nasi Bebek Bumbu Bali', 'Nasi putih, bebek goreng bumbu bali, plecing kangkung', 35000],
                ['Nasi Ayam Geprek Sambal Matah', 'Nasi putih, ayam geprek crispy, sambal matah, lalapan', 26000],
                ['Nasi Iga Bakar Madu', 'Nasi putih, iga sapi bakar madu, tumis buncis', 42000],
                ['Nasi Gulai Ayam Kampung', 'Nasi putih, gulai ayam kampung, telur balado, kerupuk', 30000],
                ['Nasi Dendeng Balado', 'Nasi putih, dendeng sapi balado, tumis daun singkong', 33000],
                ['Nasi Ikan Bakar Kecap', 'Nasi putih, ikan kembung bakar kecap, tumis kangkung', 29000],
            ],
            'Floral Bites' => [
                ['Risoles Mayo Isi Smoked Beef', 'Risoles crispy isi smoked beef dan mayones', 8000],
                ['Mini Croissant Sandwich', 'Croissant mini isi selada, telur, dan saus mustard', 10000],
                ['Kroket Kentang Keju', 'Kroket kentang lembut isi keju leleh', 7000],
                ['Chicken Katsu Bites', 'Potongan ayam katsu crispy saus mayo pedas', 9000],
                ['Pastel Tutup Ayam', 'Pastel tutup isi ayam suwir dan sayuran', 8000],
                ['Lumpia Udang Mayo', 'Lumpia crispy isi udang dan mayones pedas', 9000],
                ['Mini Quiche Lorraine', 'Quiche mini isi telur, keju, dan smoked beef', 11000],
                ['Dimsum Ayam Jamur', 'Dimsum kukus isi ayam dan jamur, saus sambal', 8500],
                ['Sosis Solo Mini', 'Telur dadar gulung isi daging cincang bumbu kari', 7500],
                ['Bruschetta Tomat Basil', 'Roti panggang topping tomat, basil, dan minyak zaitun', 9500],
            ],
            'Petite Course' => [
                ['Paket Prasmanan Klasik', 'Nasi, ayam goreng, sayur asem, tempe orek, sambal, kerupuk', 45000],
                ['Paket Prasmanan Deluxe', 'Nasi, rendang, ayam bakar, gado-gado, sup, buah potong', 65000],
                ['Paket Tumpeng Mini', 'Tumpeng mini lengkap 8 lauk untuk 10 orang', 350000],
                ['Paket BBQ Garden Party', 'Sate ayam/sapi bakar, nasi, lalapan, sambal kecap', 55000],
                ['Paket Prasmanan Seafood', 'Nasi, udang saus padang, cumi goreng tepung, sayur', 75000],
                ['Paket Prasmanan Vegetarian', 'Nasi, tahu tempe bacem, tumis sayur, gado-gado', 40000],
                ['Paket Nasi Kebuli Kambing', 'Nasi kebuli, kambing bumbu rempah, acar, kerupuk', 60000],
                ['Paket Prasmanan Western', 'Chicken steak, kentang goreng, salad, roti', 70000],
                ['Paket Nasi Liwet Komplit', 'Nasi liwet, ayam suwir, tahu tempe, lalapan, sambal', 48000],
                ['Paket Prasmanan Sunda', 'Nasi timbel, ayam goreng, sayur asem, lalapan, sambal', 50000],
            ],
            'Sweet Petals' => [
                ['Cupcake Red Velvet', 'Cupcake red velvet dengan cream cheese frosting', 12000],
                ['Puding Bunga Lavender', 'Puding lembut aroma lavender dengan saus vla', 10000],
                ['Macarons Assorted', 'Macarons aneka rasa (strawberry, pistachio, coklat) per box isi 6', 45000],
                ['Mini Tart Buah', 'Tart mini dengan topping buah segar', 15000],
                ['Choux Pastry Cream', 'Sus lembut isi vla vanilla', 9000],
                ['Brownies Fudge Coklat', 'Brownies lumer dengan taburan kacang almond', 13000],
                ['Panna Cotta Strawberry', 'Panna cotta lembut dengan saus stroberi segar', 14000],
                ['Opera Cake Slice', 'Kue lapis coklat kopi ala Prancis', 18000],
                ['Mochi Ice Cream', 'Mochi lembut isi es krim aneka rasa', 11000],
                ['Éclair Vanilla Glaze', 'Éclair isi custard vanilla dengan glaze coklat', 13000],
            ],
            'Rosé Refreshments' => [
                ['Es Teh Bunga Telang', 'Es teh dengan warna gradasi dari bunga telang', 8000],
                ['Infused Water Strawberry Mint', 'Air infus stroberi dan daun mint segar', 9000],
                ['Rose Lychee Mocktail', 'Mocktail rasa lychee dengan sirup rose', 15000],
                ['Es Kelapa Muda Gula Aren', 'Kelapa muda segar dengan gula aren', 12000],
                ['Lemonade Sparkling', 'Lemonade soda segar dengan slice lemon', 10000],
                ['Es Cincau Susu Gula Aren', 'Cincau hitam dengan susu dan gula aren', 10000],
                ['Thai Tea Milk', 'Teh thai creamy dengan susu kental manis', 12000],
                ['Es Jeruk Peras Segar', 'Perasan jeruk asli tanpa pengawet', 9000],
                ['Mango Smoothie', 'Smoothie mangga segar dengan yogurt', 14000],
                ['Wedang Jahe Serai', 'Minuman hangat jahe dan serai untuk acara outdoor', 8000],
            ],
        ];

        foreach ($data as $categoryName => $menus) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            foreach ($menus as [$name, $description, $price]) {
                Menu::firstOrCreate(
                    ['name' => $name, 'category_id' => $category->id],
                    [
                        'description' => $description,
                        'price' => $price,
                        'stock' => 50,
                    ]
                );
            }
        }
    }
}