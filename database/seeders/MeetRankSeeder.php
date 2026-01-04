<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Athlete;
use App\Models\Club;
use App\Models\Category;
use App\Models\Event;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Yaml\Yaml;

class MeetRankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama terlebih dahulu
        $this->command->info("Menghapus data Achievement lama...");
        Achievement::truncate();
        
        $this->command->info("Menghapus data Athlete lama...");
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Athlete::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->command->info("=====================================");

        // Array untuk kedua file CSV dengan gender separation
        $csvFiles = [
            'male' => database_path('seeders/csv/meet_rank_male.csv'),
            'female' => database_path('seeders/csv/meet_rank_female.csv')
        ];
        
        // Proses setiap file CSV
        foreach ($csvFiles as $gender => $csvFile) {
            $this->importFromCSV($csvFile, $gender);
        }

        $this->command->info("=====================================");
        $this->command->info("Seeding Selesai!");
        $this->command->info("=====================================");
    }

    /**
     * Import data dari CSV file
     */
    private function importFromCSV($csvFile, $gender): void
    {
        if (!file_exists($csvFile)) {
            $this->command->error("File CSV tidak ditemukan: $csvFile");
            return;
        }

        $this->command->info("=====================================");
        $this->command->info("Memulai import file: " . basename($csvFile) . " ($gender)");
        $this->command->info("=====================================");

        // Buka file CSV
        $file = fopen($csvFile, 'r');
        $header = null;
        $currentCategory = null;
        $lineCount = 0;
        $importedCount = 0;
        $meetName = null;

        // Parse baris pertama untuk mendapatkan Meet Name
        $firstLine = fgetcsv($file);
        if ($firstLine && !empty(trim($firstLine[0]))) {
            // Extract meet name dari "MEET RANK - KRASSIDIY2024"
            $meetInfo = trim($firstLine[0]);
            if (preg_match('/MEET RANK\s*-\s*(.+)/', $meetInfo, $matches)) {
                $meetName = trim($matches[1]);
            }
        }
        rewind($file);

        // Default Event Category
        $eventCategory = Category::firstOrCreate(
            ['name' => 'Swimming Competition'],
            [
                'slug' => 'swimming-competition',
                'description' => 'Kategori untuk event kompetisi renang'
            ]
        );

        // Default Event dengan data dari CSV
        $admin = Admin::first();
        $eventName = $meetName ?? 'KRASSIDIY2024';
        $event = Event::firstOrCreate(
            ['name' => $eventName],
            [
                'slug' => strtolower(str_replace(' ', '-', $eventName)),
                'location' => 'Yogyakarta',
                'start_date' => now(),
                'end_date' => now()->addDays(5),
                'description' => $eventName,
                'category_id' => $eventCategory->id,
                'organizer_id' => $admin?->id,
                'status' => 'completed'
            ]
        );

        $currentCategory = null;
        
        while (($row = fgetcsv($file)) !== false) {
            $lineCount++;
            
            // Skip baris kosong
            if (empty(array_filter($row))) {
                continue;
            }

            // Deteksi kategori (baris yang dimulai dengan angka seperti "A01", "B01", "C01", etc)
            $firstCell = trim($row[0]);
            if (preg_match('/^\(([A-Z]\d{2})\)\s+(.+)/', $firstCell, $matches)) {
                $categoryCode = $matches[1];
                $categoryName = trim($matches[2]);
                
                // Buat atau update kategori
                $currentCategory = Category::firstOrCreate(
                    ['name' => $categoryName],
                    [
                        'slug' => strtolower(str_replace(' ', '-', $categoryName)),
                        'description' => $categoryCode
                    ]
                );
                
                $this->command->info("Processing kategori: $categoryName ($categoryCode) - Gender: $gender");
                continue;
            }

            // Header row
            if ($firstCell === 'Rnk') {
                $header = array_map('trim', $row);
                continue;
            }

            // Skip jika belum ada kategori
            if (!$currentCategory) {
                continue;
            }

            // Skip jika bukan data (tidak dimulai dengan angka rank)
            if (!is_numeric($firstCell)) {
                continue;
            }

            try {
                // Parse data
                $rnk = (int)trim($row[0] ?? 0);
                $athleteId = (int)trim($row[1] ?? 0);
                $athleteName = trim($row[2] ?? '');
                $dobRaw = trim($row[4] ?? null);
                $clubName = trim($row[5] ?? '');
                $city = trim($row[6] ?? '');
                $province = trim($row[7] ?? '');
                $result = (float)trim($row[9] ?? 0);
                $fiaPoint = (float)trim($row[10] ?? 0);

                // Convert tanggal dari M/D/YYYY to YYYY-MM-DD
                $dob = null;
                if ($dobRaw) {
                    try {
                        // untuk mencoba parse sebagai M/D/YYYY or MM/DD/YYYY
                        $dateObj = \DateTime::createFromFormat('m/d/Y', $dobRaw);
                        if ($dateObj) {
                            $dob = $dateObj->format('Y-m-d');
                        }
                    } catch (\Exception $e) {
                        $dob = null;
                    }
                }
                
                // Jika birth_date kosong, alternatif tahun 2000
                if (!$dob) {
                    $dob = '2000-01-01';
                }

                // Skip jika data tidak lengkap
                if (empty($athleteName) || empty($clubName)) {
                    continue;
                }

                // Cari atau buat Club
                $club = Club::updateOrCreate(
                    ['name' => $clubName],
                    [
                        'address' => "$city, $province",
                        'city' => $city,
                        'province' => $province,
                        'phone' => '08123456789',
                        'email' => strtolower(str_replace(' ', '.', $clubName)) . '@swim-club.local',
                        'password' => bcrypt('password')
                    ]
                );

                // Cari atau buat Athlete dengan gender dari parameter
                $athlete = Athlete::updateOrCreate(
                    ['external_id' => $athleteId],
                    [
                        'name' => $athleteName,
                        'birth_date' => $dob,
                        'gender' => $gender === 'male' ? 'male' : 'female',
                        'club_id' => $club->id
                    ]
                );

                // Cek apakah achievement sudah ada
                $existingAchievement = Achievement::where([
                    ['athlete_id', '=', $athlete->id],
                    ['event_id', '=', $event->id],
                    ['category_id', '=', $currentCategory->id],
                    ['position', '=', $rnk]
                ])->exists();

                if (!$existingAchievement) {
                    // Tentukan medal berdasarkan ranking
                    $medal = match($rnk) {
                        1 => 'Gold',
                        2 => 'Silver',
                        3 => 'Bronze',
                        default => null
                    };

                    // Buat Achievement
                    Achievement::create([
                        'athlete_id' => $athlete->id,
                        'club_id' => $club->id,
                        'event_id' => $event->id,
                        'category_id' => $currentCategory->id,
                        'position' => $rnk,
                        'record_value' => $result,
                        'fina_point' => $fiaPoint,
                        'medal' => $medal,
                        'date' => now(),
                    ]);

                    $importedCount++;
                }

            } catch (\Exception $e) {
                $this->command->warn("Error pada baris $lineCount: " . $e->getMessage());
                continue;
            }
        }

        fclose($file);

        $this->command->info("=====================================");
        $this->command->info("Import file " . basename($csvFile) . " Selesai!");
        $this->command->info("Total baris CSV: $lineCount");
        $this->command->info("Data yang diimport: $importedCount");
        $this->command->info("=====================================");
    }
}
