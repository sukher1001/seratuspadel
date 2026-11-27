<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    /**
     * Seed menu makanan & minuman.
     */
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Seratus Signature Oat Latte',
                'type' => 'minuman',
                'price' => 46000,
                'unit' => 'gelas',
                'description' => 'Double ristretto Arabika Gayo dipadukan oat milk creamy dan sentuhan gula aren organik.',
            ],
            [
                'name' => 'Uji Ceremonial Matcha Cloud',
                'type' => 'minuman',
                'price' => 54000,
                'unit' => 'gelas',
                'description' => 'Matcha kelas seremonial dari Uji, Jepang, dikocok lembut dengan cold foam vanilla ringan.',
            ],
            [
                'name' => "Nuri's Cold Brew Tonic",
                'type' => 'minuman',
                'price' => 44000,
                'unit' => 'gelas',
                'description' => 'Ekstraksi cold brew 18 jam dengan tonic water dingin dan irisan jeruk kalamansi segar.',
            ],
            [
                'name' => 'Green Court Recovery Smoothie',
                'type' => 'minuman',
                'price' => 58000,
                'unit' => 'gelas',
                'description' => 'Bayam organik, alpukat, pisang cavendish, air kelapa muda, dan whey protein isolate 24g.',
            ],
            [
                'name' => 'Yuzu Electrolyte Cooler',
                'type' => 'minuman',
                'price' => 42000,
                'unit' => 'gelas',
                'description' => 'Perasan yuzu Jepang, garam laut mineral, madu hutan, dan air kelapa dingin untuk rehidrasi cepat.',
            ],
            [
                'name' => "Nuri's Nest Truffle Mushroom Pasta",
                'type' => 'makanan',
                'price' => 118000,
                'unit' => 'porsi',
                'description' => 'Tagliatelle segar dimasak dengan jamur champignon panggang, krim parmesan, dan minyak truffle.',
            ],
            [
                'name' => 'Grilled Lemongrass Chicken Bowl',
                'type' => 'makanan',
                'price' => 96000,
                'unit' => 'porsi',
                'description' => 'Dada ayam panggang bumbu serai di atas nasi cokelat hangat, edamame, acar lobak, dan saus wijen.',
            ],
            [
                'name' => 'Nasi Goreng Kampung Nuri',
                'type' => 'makanan',
                'price' => 88000,
                'unit' => 'porsi',
                'description' => 'Nasi goreng rempah tradisional dengan udang panggang, telur mata sapi kampung, dan kerupuk emping.',
            ],
            [
                'name' => 'Pistachio & Kaya Croissant',
                'type' => 'makanan',
                'price' => 45000,
                'unit' => 'pcs',
                'description' => 'Croissant butter Prancis berlapis renyah berisi selai srikaya pandan buatan dapur dan pistachio panggang.',
            ],
            [
                'name' => 'Truffle Parmesan Fries',
                'type' => 'makanan',
                'price' => 52000,
                'unit' => 'porsi',
                'description' => 'Kentang goreng potongan tebal ditaburi keju parmigiano reggiano dan parsley segar untuk berbagi di meja.',
            ],
        ];

        foreach ($menus as $data) {
            $menu = Menu::firstOrNew(['name' => $data['name']]);

            if (! $menu->exists) {
                $menu->fill($data + [
                    'code' => 'TMP-'.Str::upper(Str::random(10)),
                    'stock' => null,
                    'is_active' => true,
                ]);
                $menu->save();

                $menu->update([
                    'code' => 'MNU-'.str_pad((string) $menu->id, 4, '0', STR_PAD_LEFT),
                ]);

                continue;
            }

            $menu->fill($data)->save();
        }
    }
}
