<?php

namespace Database\Seeders;

use App\Models\AiConversation;
use App\Models\AppNotification;
use App\Models\MatchRecord;
use App\Models\PlayerProfile;
use App\Models\SkillAssessment;
use App\Models\Team;
use App\Models\TrainingProgram;
use App\Models\TrainingSchedule;
use App\Models\User;
use App\Services\AiFutsalTrainerService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $aiService = new AiFutsalTrainerService;

        $admin = User::create([
            'name' => 'Admin FUTSALIQ',
            'email' => 'admin@futsaliq.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '0812-1000-0001',
        ]);

        $coach = User::create([
            'name' => 'Coach Raka Pratama',
            'email' => 'coach@futsaliq.id',
            'password' => Hash::make('password'),
            'role' => 'coach',
            'phone' => '0812-2000-0002',
        ]);

        $defaultTeam = Team::create([
            'name' => 'FUTSALIQ United',
            'short_code' => 'FIQ',
            'city' => 'Jakarta',
            'home_court' => 'GOR Futsal Arena Utama',
            'coach_id' => $coach->id,
        ]);

        $playersData = [
            [
                'name' => 'Moch. Wildan',
                'email' => 'wildan@futsaliq.id',
                'position' => 'Kiper',
                'jersey' => 20,
                'avatar' => 'players/wildan.png',
                'foot' => 'Kanan',
                'height' => 180,
                'weight' => 74,
                'age' => 22,
                'history' => [
                    ['date' => '2026-04-14', 'passing' => 76, 'shooting' => 56, 'dribbling' => 60, 'speed' => 74, 'stamina' => 73, 'control' => 80],
                    ['date' => '2026-05-14', 'passing' => 80, 'shooting' => 58, 'dribbling' => 62, 'speed' => 77, 'stamina' => 76, 'control' => 84],
                ],
            ],
            [
                'name' => 'Zakir Nayyif',
                'email' => 'zakir@futsaliq.id',
                'position' => 'Anchor',
                'jersey' => 4,
                'avatar' => 'players/zakir.png',
                'foot' => 'Kanan',
                'height' => 176,
                'weight' => 70,
                'age' => 22,
                'history' => [
                    ['date' => '2026-03-12', 'passing' => 81, 'shooting' => 66, 'dribbling' => 70, 'speed' => 72, 'stamina' => 78, 'control' => 79],
                    ['date' => '2026-05-12', 'passing' => 86, 'shooting' => 69, 'dribbling' => 73, 'speed' => 74, 'stamina' => 82, 'control' => 83],
                ],
            ],
            [
                'name' => 'Hanif Ash shidqi',
                'email' => 'hanif.ash@futsaliq.id',
                'position' => 'Flank Kanan',
                'jersey' => 34,
                'avatar' => 'players/hanif-ash.png',
                'foot' => 'Kanan',
                'height' => 174,
                'weight' => 66,
                'age' => 21,
                'history' => [
                    ['date' => '2026-03-15', 'passing' => 78, 'shooting' => 74, 'dribbling' => 83, 'speed' => 82, 'stamina' => 75, 'control' => 81],
                    ['date' => '2026-05-15', 'passing' => 83, 'shooting' => 78, 'dribbling' => 87, 'speed' => 86, 'stamina' => 79, 'control' => 85],
                ],
            ],
            [
                'name' => 'Hanif Faiza',
                'email' => 'player@futsaliq.id',
                'position' => 'Flank Kiri',
                'jersey' => 10,
                'avatar' => 'players/hanif-faiza.png',
                'foot' => 'Kanan',
                'height' => 173,
                'weight' => 65,
                'age' => 21,
                'history' => [
                    ['date' => '2026-01-15', 'passing' => 70, 'shooting' => 60, 'dribbling' => 76, 'speed' => 72, 'stamina' => 58, 'control' => 74],
                    ['date' => '2026-02-15', 'passing' => 74, 'shooting' => 64, 'dribbling' => 80, 'speed' => 74, 'stamina' => 60, 'control' => 77],
                    ['date' => '2026-03-15', 'passing' => 79, 'shooting' => 67, 'dribbling' => 84, 'speed' => 76, 'stamina' => 62, 'control' => 80],
                    ['date' => '2026-04-15', 'passing' => 82, 'shooting' => 70, 'dribbling' => 87, 'speed' => 77, 'stamina' => 64, 'control' => 82],
                    ['date' => '2026-05-15', 'passing' => 85, 'shooting' => 72, 'dribbling' => 90, 'speed' => 78, 'stamina' => 65, 'control' => 85],
                ],
            ],
            [
                'name' => 'Alif Nabil',
                'email' => 'alif@futsaliq.id',
                'position' => 'Pivot',
                'jersey' => 12,
                'avatar' => 'players/alif-nabil.png',
                'foot' => 'Kanan',
                'height' => 178,
                'weight' => 72,
                'age' => 23,
                'history' => [
                    ['date' => '2026-03-10', 'passing' => 76, 'shooting' => 82, 'dribbling' => 74, 'speed' => 70, 'stamina' => 72, 'control' => 80],
                    ['date' => '2026-05-10', 'passing' => 80, 'shooting' => 88, 'dribbling' => 77, 'speed' => 73, 'stamina' => 75, 'control' => 84],
                ],
            ],
        ];

        $firstPlayer = null;

        foreach ($playersData as $idx => $p) {
            $player = User::create([
                'name' => $p['name'],
                'email' => $p['email'],
                'password' => Hash::make('password'),
                'role' => 'player',
                'phone' => '0812-3000-000'.($idx + 1),
            ]);

            if ($idx === 0) {
                $firstPlayer = $player;
            }

            PlayerProfile::create([
                'user_id' => $player->id,
                'team_id' => $defaultTeam->id,
                'position' => $p['position'],
                'jersey_number' => $p['jersey'],
                'preferred_foot' => $p['foot'],
                'height_cm' => $p['height'],
                'weight_kg' => $p['weight'],
                'age' => $p['age'],
                'team_name' => 'FUTSALIQ United',
                'avatar_path' => $p['avatar'] ?? null,
                'bio' => "Pemain posisi {$p['position']} yang aktif mengikuti program latihan berbasis data AI.",
            ]);

            $lastAssessment = null;
            foreach ($p['history'] as $h) {
                $overall = (int) round(($h['passing'] + $h['shooting'] + $h['dribbling'] + $h['speed'] + $h['stamina'] + $h['control']) / 6);
                $lastAssessment = SkillAssessment::create([
                    'player_id' => $player->id,
                    'assessed_by' => $coach->id,
                    'assessed_at' => $h['date'],
                    'passing' => $h['passing'],
                    'shooting' => $h['shooting'],
                    'dribbling' => $h['dribbling'],
                    'speed' => $h['speed'],
                    'stamina' => $h['stamina'],
                    'ball_control' => $h['control'],
                    'overall_score' => $overall,
                    'notes' => 'Evaluasi rutin bulanan bersama Coach Raka.',
                ]);
            }

            if ($lastAssessment) {
                $aiService->generateFromAssessment($player, $lastAssessment);
            }
        }

        // Training Programs
        $programs = [
            [
                'title' => 'High-Intensity Futsal Stamina & Transition',
                'category' => 'Fitness',
                'difficulty' => 'Pro',
                'duration_minutes' => 75,
                'description' => 'Program peningkatan daya tahan aerobik dan anaerobik untuk menjaga intensitas pressing selama 2x20 menit.',
                'drills' => ['Shuttle Run 10-20-10m (6x)', '4v4 High Press Transition', 'Repeated Sprint Ability'],
            ],
            [
                'title' => 'Precision Passing & Rondo 1-Touch',
                'category' => 'Passing',
                'difficulty' => 'Intermediate',
                'duration_minutes' => 60,
                'description' => 'Melatih akurasi umpan pendek, tempo permainan, dan pergerakan tanpa bola dengan sistem Rondo.',
                'drills' => ['Rondo 4v1 1-Touch', 'Wall Pass Parallel 1-2', '3v2 Build-Up Under Pressure'],
            ],
            [
                'title' => 'Lethal Finishing & Pivot Shooting',
                'category' => 'Shooting',
                'difficulty' => 'Intermediate',
                'duration_minutes' => 60,
                'description' => 'Fokus pada penyelesaian akhir dari sudut sempit, toe-poke cepat, dan first-time cut-back.',
                'drills' => ['Cut-Back First-Time Shot', 'Pivot Turn & Finish', 'Power Toe-Poke Target'],
            ],
            [
                'title' => 'Sole-Control & 1v1 Flank Dribbling',
                'category' => 'Dribbling',
                'difficulty' => 'Beginner',
                'duration_minutes' => 50,
                'description' => 'Menguasai kontrol bola telapak kaki (sole) dan eksplosivitas duel 1v1 di area flank.',
                'drills' => ['Cone Slalom Sole-Roll', '1v1 Beat-the-Defender', 'Close-Space Shielding'],
            ],
        ];

        $createdPrograms = [];
        foreach ($programs as $prog) {
            $createdPrograms[] = TrainingProgram::create([
                'coach_id' => $coach->id,
                'title' => $prog['title'],
                'category' => $prog['category'],
                'difficulty' => $prog['difficulty'],
                'duration_minutes' => $prog['duration_minutes'],
                'description' => $prog['description'],
                'drills' => $prog['drills'],
            ]);
        }

        // Training Schedules
        TrainingSchedule::create([
            'training_program_id' => $createdPrograms[0]->id,
            'coach_id' => $coach->id,
            'title' => 'Sesi HIIT Stamina & Pressing Transisi',
            'scheduled_at' => now()->addDays(1)->setTime(19, 0),
            'location' => 'GOR Futsal Arena Utama',
            'status' => 'upcoming',
            'target_position' => 'Semua Posisi',
            'notes' => 'Wajib bawa sepatu indoor sol non-marking dan botol minum.',
        ]);

        TrainingSchedule::create([
            'training_program_id' => $createdPrograms[1]->id,
            'coach_id' => $coach->id,
            'title' => 'Taktik Build-Up 4-0 & Rondo Cepat',
            'scheduled_at' => now()->addDays(3)->setTime(20, 0),
            'location' => 'Lapangan FUTSALIQ Lab A',
            'status' => 'upcoming',
            'target_position' => 'Flank & Anchor',
            'notes' => 'Fokus rotasi cepat dan komunikasi antar lini.',
        ]);

        TrainingSchedule::create([
            'training_program_id' => $createdPrograms[2]->id,
            'coach_id' => $coach->id,
            'title' => 'Finishing Clinic & Set-Piece Attack',
            'scheduled_at' => now()->addDays(5)->setTime(18, 30),
            'location' => 'GOR Futsal Arena Utama',
            'status' => 'upcoming',
            'target_position' => 'Pivot & Flank',
            'notes' => 'Latihan eksekusi bola mati dan second-post finishing.',
        ]);

        // Match Records
        $matches = [
            ['opponent' => 'Garuda Futsal Club', 'date' => '2026-04-05', 'gf' => 5, 'ga' => 2, 'res' => 'win', 'pos' => 58, 'sot' => 14, 'pass' => 84],
            ['opponent' => 'Bintang Timur Academy', 'date' => '2026-04-19', 'gf' => 3, 'ga' => 3, 'res' => 'draw', 'pos' => 51, 'sot' => 9, 'pass' => 79],
            ['opponent' => 'Spartan Metro FC', 'date' => '2026-05-03', 'gf' => 4, 'ga' => 1, 'res' => 'win', 'pos' => 62, 'sot' => 16, 'pass' => 87],
            ['opponent' => 'Cosmo Strikers', 'date' => '2026-05-17', 'gf' => 6, 'ga' => 3, 'res' => 'win', 'pos' => 60, 'sot' => 18, 'pass' => 86],
        ];

        foreach ($matches as $m) {
            MatchRecord::create([
                'team_name' => 'FUTSALIQ United',
                'opponent_name' => $m['opponent'],
                'match_date' => $m['date'],
                'goals_for' => $m['gf'],
                'goals_against' => $m['ga'],
                'result' => $m['res'],
                'possession_pct' => $m['pos'],
                'shots_on_target' => $m['sot'],
                'pass_accuracy_pct' => $m['pass'],
            ]);
        }

        if ($firstPlayer) {
            AiConversation::create([
                'user_id' => $firstPlayer->id,
                'role' => 'assistant',
                'message' => "Halo {$firstPlayer->name}! Saya AI Futsal Coach FUTSALIQ. Skor Dribbling kamu sudah sangat tajam (90/100), namun Stamina (65/100) perlu ditingkatkan agar performa di menit akhir tetap maksimal. Ada yang ingin kamu konsultasikan?",
            ]);

            AppNotification::create([
                'user_id' => $firstPlayer->id,
                'title' => 'Jadwal Latihan Besok Malam',
                'message' => 'Sesi HIIT Stamina & Pressing Transisi pukul 19:00 di GOR Futsal Arena Utama.',
                'type' => 'schedule',
                'is_read' => false,
            ]);
        }

        $this->call(TacticalPlaybookSeeder::class);
        $this->call(DefensivePlaybookSeeder::class);
    }
}
