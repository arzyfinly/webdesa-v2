<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use App\Models\ModuleType;
use App\Models\MenuLandingPage;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::table('menu_landing_pages')->insert([
            ['name' => 'Beranda', 'slug' => 'beranda', 'parent_id' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $profilDesaId = DB::table('menu_landing_pages')->insertGetId([
            'name' => 'Profil Desa',
            'slug' => 'profil-desa',
            'parent_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('menu_landing_pages')->insert([
            [
                'name' => 'Visi & Misi',
                'slug' => 'visi-misi',
                'parent_id' => $profilDesaId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('menu_landing_pages')->insert([
            [
                'name' => 'Sejarah',
                'slug' => 'sejarah',
                'parent_id' => $profilDesaId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('menu_landing_pages')->insert([
            [
                'name' => 'Fasilitas Umum',
                'slug' => 'fasilitas-umum',
                'parent_id' => $profilDesaId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        DB::table('menu_landing_pages')->insert([
            [
                'name' => 'Profile Kepala Desa',
                'slug' => 'profile-kepala-desa',
                'parent_id' => $profilDesaId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

      DB::table('module_types')->insert([
            ['name' => 'news', 'label' => 'Berita', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'event', 'label' => 'Agenda', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'announcement', 'label' => 'Pengumuman', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'gallery', 'label' => 'Galeri', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'list', 'label' => 'List', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'text', 'label' => 'Text', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $newsType = ModuleType::where('name', 'news')->first();
        $eventType = ModuleType::where('name', 'event')->first();
        $announcementType = ModuleType::where('name', 'announcement')->first();


        $menu1 = MenuLandingPage::find(1); // Ganti dengan cara dinamis atau sesuai kebutuhan
        $menu2 = MenuLandingPage::find(2);
        $menu3 = MenuLandingPage::find(3);
        // Module Seeder
        DB::table('modules')->insert([
            [
                'module_type_id' => $newsType->id,
                'title' => 'Gotong Royong di Dusun A',
                'content' => 'Warga bergotong royong membersihkan saluran air.',
                'slug' => 'warga-bergotong-royong-membersihkan-saluran-air.',
                'image' => 'gotong-royong.jpg',
                'date' => now(),
                'time' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'module_type_id' => $eventType->id,
                'title' => 'Musyawarah Desa 2025',
                'content' => 'Agenda musyawarah rencana pembangunan desa.',
                'slug' => 'agenda-musyawarah-rencana-pembangunan-desa.',
                'date' => now(),
                'time' => now(),
                'image' => 'musyawarah.jpg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'module_type_id' => $announcementType->id,
                'title' => 'Pengumuman Vaksin Gratis',
                'content' => 'Vaksinasi Covid-19 gratis di Balai Desa.',
                'slug' => 'Vaksinasi Covid-19 gratis di Balai Desa.',
                'image' => 'vaksin.jpg',
                'date' => now(),
                'time' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // Module Position Seeder
        DB::table('module_positions')->insert([
            ['module_id' => 1, 'menu_landing_page_id' => 1, 'position' => 'leftevent', 'order' => 1, 'active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['module_id' => 2, 'menu_landing_page_id' => 1, 'position' => 'leftnews', 'order' => 2, 'active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['module_id' => 3, 'menu_landing_page_id' => 3, 'position' => 'leftevent', 'order' => 3, 'active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->call([
            UserSeeder::class,
            MenuSeeder::class,
            PermissionSettingSeeder::class,
            PendudukSeeder::class,
        ]);
    }
}
