<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            StudyProgramSeeder::class,
            // Setelah StudyProgramSeeder: program keahlian sudah ada, jadi
            // seeder ini tinggal mengisi isi kartunya dan guru pengajarnya.
            JoinUsProgramSeeder::class,
            JoinUsSeeder::class,
            // Data contoh Lulusan Terbaik (placeholder, bukan data sebenarnya).
            DistinguishedAlumniSeeder::class,
            // Sarana Prasarana: butuh StudyProgramSeeder supaya pivot
            // program keahlian bisa diisi. Idempoten, jadi aman dijalankan ulang.
            FacilitySeeder::class,
            // Unit BLUD. Menyalin foto halaman /blud dari public/ ke disk
            // publik sekaligus mengisi tabelnya.
            BusinessUnitSeeder::class,
            // Dudi PKL untuk halaman /informasi/pkl, sekaligus menyalin gambar
            // dummy monogram dari public/gambar/pkl/ ke disk publik.
            PklPartnerSeeder::class,
            // Mitra Teaching Factory untuk halaman /profil/teaching-factory.
            // Butuh StudyProgramSeeder supaya relasi jurusannya bisa diisi.
            TeachingFactorySeeder::class,
        ]);
    }
}
