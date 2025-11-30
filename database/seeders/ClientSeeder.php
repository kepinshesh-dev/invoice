<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing clients to avoid duplicates
        DB::table('clients')->delete();
        
        $clients = [
            [
                'name' => 'PT. Mega Karya Mandiri',
                'email' => 'finance@megakarma.com',
                'phone' => '021-5523-8876',
                'address' => 'Jl. Gatot Subroto Kav. 32-34, Jakarta Selatan 12950',
                'company' => 'PT. Mega Karya Mandiri',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PT. Citra Teknologi Indonesia',
                'email' => 'billing@citratek.id',
                'phone' => '022-7331-1234',
                'address' => 'Gedung Wisma BII, Jl. Jend. Sudirman No. 51, Jakarta 12190',
                'company' => 'PT. Citra Teknologi Indonesia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'CV. Anugrah Jaya Abadi',
                'email' => 'invoice@anugrahjaya.com',
                'phone' => '031-5689-0123',
                'address' => 'Jl. Raya Gubeng Pojok No. 28, Surabaya 60281',
                'company' => 'CV. Anugrah Jaya Abadi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PT. Digital Solusi Nusantara',
                'email' => 'accounting@digitalsolusi.co.id',
                'phone' => '0271-645-789',
                'address' => 'Jl. Solo-Yogyakarta Km. 12, Solo 57174',
                'company' => 'PT. Digital Solusi Nusantara',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PT. Prima Cipta Semesta',
                'email' => 'payment@primacipta.com',
                'phone' => '061-4522-3344',
                'address' => 'Jl. Sisingamangaraja No. 88, Medan 20112',
                'company' => 'PT. Prima Cipta Semesta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'CV. Karya Mitra Sejati',
                'email' => 'finance@karyamitra.com',
                'phone' => '0741-32145',
                'address' => 'Jl. Teuku Umar No. 145, Jambi 36113',
                'company' => 'CV. Karya Mitra Sejati',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PT. Inti Persada Teknologi',
                'email' => 'billing@intipersada.co.id',
                'phone' => '0361-223344',
                'address' => 'Jl. Raya Kuta No. 99, Badung, Bali 80361',
                'company' => 'PT. Inti Persada Teknologi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PT. Berkah Makmur Sejahtera',
                'email' => 'invoice@berkahmakmur.com',
                'phone' => '0411-361234',
                'address' => 'Jl. Sultan Hasanuddin No. 45, Makassar 90113',
                'company' => 'PT. Berkah Makmur Sejahtera',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
        
        $this->command->info('✅ Real clients data seeded successfully!');
    }
}
