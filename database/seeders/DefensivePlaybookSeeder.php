<?php

namespace Database\Seeders;

use App\Models\TacticalPlay;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DefensivePlaybookSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            // 1. Defensive Systems (8)
            ['Defensive Systems', 'Man-to-Man Defense', 'Beginner', 'Semua Posisi', 'Menempel ketat setiap pemain lawan', 'Sistem pertahanan individu di mana setiap pemain bertahan bertanggung jawab penuh menjaga satu pemain lawan di mana pun ia bergerak.'],
            ['Defensive Systems', 'Zonal Defense', 'Intermediate', 'Semua Posisi', 'Menutup ruang tengah & jalur umpan', 'Pemain bertahan menjaga area/zona tertentu dan bergeser kompak mengikuti posisi bola (ball-oriented) untuk menutup celah tengah.'],
            ['Defensive Systems', 'High Press', 'Pro', 'Semua Posisi', 'Merebut bola di area pertahanan lawan', 'Menekan lawan sejak dari garis pertahanan mereka sendiri untuk memaksa kesalahan build-up dan merebut bola dekat gawang lawan.'],
            ['Defensive Systems', 'Mid Block', 'Intermediate', 'Semua Posisi', 'Mengontrol tempo di garis tengah', 'Pertahanan dimulai dari area garis tengah lapangan untuk menutup akses ke Pivot lawan sebelum memicu pressing.'],
            ['Defensive Systems', 'Low Block', 'Beginner', 'Anchor', 'Melindungi area gawang (10 meter)', 'Menarik seluruh pemain ke area pertahanan sendiri di depan kotak penalti untuk mempersempit ruang tembak dan umpan tiang kedua.'],
            ['Defensive Systems', 'Pressing Trap', 'Pro', 'Flank', 'Menjebak pembawa bola di garis samping', 'Menggiring lawan mengumpan ke sisi touchline lalu menutup seluruh opsi umpan dengan double-team.'],
            ['Defensive Systems', 'Defensive Rotation', 'Pro', 'Anchor', 'Menukar penjagaan tanpa celah', 'Koordinasi rotasi dan saling mengisi posisi saat salah satu pemain bertahan terpancing keluar oleh rotasi serangan lawan.'],
            ['Defensive Systems', 'Defensive Transition', 'Beginner', 'Semua Posisi', 'Menghentikan serangan balik lawan', 'Reaksi cepat dalam 3 detik pertama setelah kehilangan bola untuk segera kembali ke belakang garis bola (goal-side).'],

            // 2. Defensive Formations (3)
            ['Defensive Formations', '2-2 Defensive Shape', 'Beginner', 'Semua Posisi', 'Keseimbangan 2 lini sejajar', 'Dua pemain depan menutup jalur umpan tengah sementara dua pemain belakang menjaga kedalaman dan tiang kedua.'],
            ['Defensive Formations', '3-1 Defensive Shape', 'Intermediate', 'Anchor', 'Perlindungan Anchor & Pressing Depan', 'Satu pemain depan menekan pembawa bola lawan, dua flank menutup sisi sayap, dan satu Anchor mengawal area depan gawang.'],
            ['Defensive Formations', 'Diamond 1-2-1 Defensive Shape', 'Intermediate', 'Anchor', 'Melindungi garis tengah & sudut tembak', 'Bentuk berlian (1 depan, 2 flank, 1 anchor) yang sangat efektif menutup jalur umpan vertikal ke Pivot lawan.'],

            // 3. Defensive Movement Library (10)
            ['Defensive Movement Library', 'Covering', 'Beginner', 'Anchor', 'Melindungi rekan yang melakukan pressing', 'Pemain terdekat kedua selalu berada di posisi diagonal belakang rekan yang menekan untuk mengantisipasi jika rekan dilewati 1v1.'],
            ['Defensive Movement Library', 'Defensive Balance', 'Intermediate', 'Flank', 'Menjaga sisi lemah (weak-side)', 'Pemain di sisi berlawanan dari bola bergeser ke tengah untuk menjaga keseimbangan dan menutup umpan diagonal/tiang kedua.'],
            ['Defensive Movement Library', 'Pressing Trap Movement', 'Pro', 'Flank', 'Pergerakan menjebak ke garis tepi', 'Pemain pertama menutup jalur tengah (inside shadow) agar lawan terpaksa menggiring ke garis tepi sebelum rekan kedua mengunci.'],
            ['Defensive Movement Library', 'Defensive Rotation Pattern', 'Pro', 'Semua Posisi', 'Pola tukar jaga berantai', 'Saat Pivot lawan turun atau Flank memotong ke tengah, pemain bertahan bertukar tugas menjaga agar tidak ada lawan yang bebas.'],
            ['Defensive Movement Library', 'Recovery Run', 'Beginner', 'Semua Posisi', 'Sprint kembali ke posisi goal-side', 'Lari pemulihan tercepat menuju area gawang sendiri ketika lawan berhasil melewati garis pressing pertama.'],
            ['Defensive Movement Library', 'Second Post Coverage', 'Beginner', 'Flank', 'Menutup tiang kedua dari cut-back', 'Flank sisi jauh turun sejajar garis gawang (tiang kedua) untuk memotong umpan tarik mendatar dari sisi sayap lawan.'],
            ['Defensive Movement Library', 'Goalkeeper Support', 'Intermediate', 'Kiper', 'Kiper menyapu bola terobosan (sweeper)', 'Kiper keluar dari garis gawang untuk berkomunikasi, menutup sudut tembak, dan menyapu umpan terobosan di belakang Anchor.'],
            ['Defensive Movement Library', '1v1 Defense', 'Beginner', 'Semua Posisi', 'Memenangkan duel satu lawan satu', 'Posisi tubuh miring (side-on), lutut ditekuk, menjaga jarak aman agar tidak mudah dilewati dribble lawan.'],
            ['Defensive Movement Library', '2v1 Defense', 'Pro', 'Anchor', 'Menunda serangan 2 lawan 1', 'Satu defender menjaga posisi tengah antara pembawa bola dan penerima umpan untuk memaksa tembakan sulit atau mengulur waktu.'],
            ['Defensive Movement Library', 'Pivot Defense', 'Intermediate', 'Anchor', 'Mencegah Pivot menerima & memutar bola', 'Menempel di samping/depan Pivot lawan (fronting) untuk memotong jalur umpan sebelum bola sampai ke kaki Pivot.'],
        ];

        foreach ($catalog as [$category, $title, $difficulty, $position, $objective, $overview]) {
            $slug = Str::slug($title);
            [$frames, $arrows, $zones, $steps] = $this->buildDefenseSimulation($slug, $category, $title);

            TacticalPlay::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'category' => $category,
                    'difficulty' => $difficulty,
                    'target_position' => $position,
                    'objective' => $objective,
                    'overview' => $overview,
                    'objectives' => [
                        $objective,
                        'Menjaga kekompakan 5 pemain bertahan termasuk komunikasi dengan Kiper.',
                        'Memaksa lawan melakukan umpan berisiko atau tembakan dari sudut sempit.',
                    ],
                    'advantages' => [
                        'Mengurangi peluang tembakan bersih lawan di depan kotak penalti.',
                        'Memudahkan transisi serangan balik begitu bola berhasil direbut.',
                    ],
                    'disadvantages' => [
                        'Membutuhkan stamina, konsentrasi, dan komunikasi konstan sepanjang laga.',
                        'Kesalahan satu pemain dalam bergeser dapat membuka celah di tiang kedua.',
                    ],
                    'when_to_use' => "Digunakan ketika menghadapi lawan dengan pola serangan aktif atau saat tim perlu menerapkan {$title} untuk mengamankan area {$position}.",
                    'common_mistakes' => [
                        'Pemain bertahan terpancing bola (ball-watching) sehingga lupa menjaga lawan di tiang kedua.',
                        'Jarak antar pemain bertahan terlalu jauh sehingga mudah ditembus umpan vertikal.',
                    ],
                    'coaching_instructions' => [
                        'Posisi awal: Selalu posisikan tubuh di antara bola dan gawang (goal-side).',
                        'Pergerakan pemain: Bergeser bersamaan (compact shifting) setiap kali bola berpindah.',
                    ],
                    'recommended_drills' => [
                        "Drill Pertahanan 5v5 Fokus {$title} (20 Menit)",
                        'Latihan Reaksi Covering & Second Post Coverage (15 Menit)',
                    ],
                    'steps' => $steps,
                    'frames' => $frames,
                    'arrows' => $arrows,
                    'zones' => $zones,
                ]
            );
        }
    }

    /**
     * @return array{0: array<int, mixed>, 1: array<int, mixed>, 2: array<int, mixed>, 3: array<int, string>}
     */
    private function buildDefenseSimulation(string $slug, string $category, string $title): array
    {
        // Blue = FUTSALIQ Defenders (left side defending left goal x=10, y=50)
        // Red = Opponent Attackers (right side attacking left goal)
        if (str_contains($slug, 'high-press') || str_contains($slug, 'pressing-trap')) {
            return [
                [
                    ['t' => 0.0, 'ball' => [84, 50], 'team' => [[12, 50, 'GK'], [44, 50, '4'], [62, 24, '34'], [62, 76, '10'], [74, 48, '12']], 'opp' => [[90, 50, 'L1'], [76, 22, 'L2'], [76, 78, 'L3'], [62, 50, 'L4'], [46, 50, 'L5']]],
                    ['t' => 0.25, 'ball' => [76, 22], 'team' => [[12, 50, 'GK'], [46, 44, '4'], [66, 22, '34'], [58, 62, '10'], [74, 38, '12']], 'opp' => [[90, 50, 'L1'], [76, 22, 'L2'], [76, 74, 'L3'], [62, 48, 'L4'], [48, 46, 'L5']]],
                    ['t' => 0.50, 'ball' => [70, 18], 'team' => [[14, 50, 'GK'], [48, 38, '4'], [70, 20, '34'], [56, 52, '10'], [72, 28, '12']], 'opp' => [[90, 50, 'L1'], [70, 18, 'L2'], [74, 68, 'L3'], [60, 44, 'L4'], [48, 42, 'L5']]],
                    ['t' => 0.75, 'ball' => [68, 22], 'team' => [[14, 50, 'GK'], [48, 36, '4'], [68, 22, '34'], [58, 48, '10'], [70, 26, '12']], 'opp' => [[90, 50, 'L1'], [68, 16, 'L2'], [72, 64, 'L3'], [58, 44, 'L4'], [50, 40, 'L5']]],
                    ['t' => 1.0, 'ball' => [80, 24], 'team' => [[14, 50, 'GK'], [52, 38, '4'], [72, 22, '34'], [62, 48, '10'], [76, 26, '12']], 'opp' => [[90, 50, '1'], [68, 18, 'L2'], [70, 62, 'L3'], [58, 46, 'L4'], [52, 42, 'L5']]],
                ],
                [
                    ['fromT' => 0.05, 'toT' => 0.25, 'type' => 'pass', 'x1' => 84, 'y1' => 50, 'x2' => 76, 'y2' => 22],
                    ['fromT' => 0.25, 'toT' => 0.50, 'type' => 'move', 'x1' => 62, 'y1' => 24, 'x2' => 70, 'y2' => 20],
                    ['fromT' => 0.30, 'toT' => 0.65, 'type' => 'move', 'x1' => 74, 'y1' => 48, 'x2' => 70, 'y2' => 26],
                    ['fromT' => 0.75, 'toT' => 1.0, 'type' => 'pass', 'x1' => 68, 'y1' => 22, 'x2' => 80, 'y2' => 24],
                ],
                [
                    ['x' => 60, 'y' => 10, 'w' => 28, 'h' => 34, 'label' => 'Pressing Trap Zone'],
                ],
                [
                    "Posisi Awal: Tim menerapkan {$title} dengan garis pertahanan tinggi.",
                    'Pergerakan Lawan: Kiper lawan mengumpan ke sisi sayap atas (L2).',
                    'Reaksi Bertahan: #34 langsung menutup jalur tengah dan #12 datang menjebak di garis tepi.',
                    'Perubahan Posisi: #10 dan #4 bergeser menutup jalur umpan balik ke tengah.',
                    'Hasil Akhir: Bola berhasil direbut oleh #34/#12 di zona jebakan.',
                ],
            ];
        }

        if (str_contains($slug, 'low-block') || str_contains($slug, 'second-post') || str_contains($slug, '2-2') || str_contains($slug, '4-vs-5')) {
            return [
                [
                    ['t' => 0.0, 'ball' => [54, 24], 'team' => [[10, 50, 'GK'], [24, 34, '4'], [24, 66, '10'], [38, 34, '34'], [38, 66, '12']], 'opp' => [[90, 50, 'L1'], [54, 24, 'L2'], [56, 76, 'L3'], [44, 48, 'L4'], [30, 74, 'L5']]],
                    ['t' => 0.25, 'ball' => [56, 76], 'team' => [[10, 50, 'GK'], [24, 40, '4'], [24, 68, '10'], [36, 40, '34'], [38, 70, '12']], 'opp' => [[90, 50, 'L1'], [54, 26, 'L2'], [56, 76, 'L3'], [44, 52, 'L4'], [28, 74, 'L5']]],
                    ['t' => 0.50, 'ball' => [44, 82], 'team' => [[10, 54, 'GK'], [22, 48, '4'], [24, 72, '10'], [34, 50, '34'], [36, 74, '12']], 'opp' => [[90, 50, 'L1'], [52, 30, 'L2'], [44, 82, 'L3'], [42, 56, 'L4'], [26, 36, 'L5']]],
                    ['t' => 0.75, 'ball' => [28, 42], 'team' => [[10, 50, 'GK'], [22, 38, '4'], [24, 68, '10'], [32, 48, '34'], [36, 72, '12']], 'opp' => [[90, 50, 'L1'], [50, 34, 'L2'], [42, 82, 'L3'], [40, 56, 'L4'], [24, 36, 'L5']]],
                    ['t' => 1.0, 'ball' => [46, 44], 'team' => [[10, 50, 'GK'], [24, 38, '4'], [26, 66, '10'], [36, 46, '34'], [38, 68, '12']], 'opp' => [[90, 50, 'L1'], [50, 36, 'L2'], [44, 80, 'L3'], [42, 56, 'L4'], [26, 38, 'L5']]],
                ],
                [
                    ['fromT' => 0.05, 'toT' => 0.25, 'type' => 'pass', 'x1' => 54, 'y1' => 24, 'x2' => 56, 'y2' => 76],
                    ['fromT' => 0.25, 'toT' => 0.50, 'type' => 'move', 'x1' => 56, 'y1' => 76, 'x2' => 44, 'y2' => 82],
                    ['fromT' => 0.30, 'toT' => 0.75, 'type' => 'move', 'x1' => 24, 'y1' => 40, 'x2' => 22, 'y2' => 38],
                    ['fromT' => 0.50, 'toT' => 0.75, 'type' => 'pass', 'x1' => 44, 'y1' => 82, 'x2' => 28, 'y2' => 42],
                    ['fromT' => 0.75, 'toT' => 1.0, 'type' => 'pass', 'x1' => 22, 'y1' => 38, 'x2' => 46, 'y2' => 44],
                ],
                [
                    ['x' => 16, 'y' => 24, 'w' => 26, 'h' => 52, 'label' => 'Compact Defense Zone'],
                ],
                [
                    "Posisi Awal: Empat pemain bertahan membentuk blok rapat ({$title}) di depan gawang.",
                    'Pergerakan Lawan: Lawan memindahkan bola ke sisi sayap bawah dan mengirim cut-back ke tiang kedua.',
                    'Reaksi Bertahan: #12 dan #10 menutup sudut tembak, sementara #4 turun menjaga tiang kedua.',
                    'Perubahan Posisi: Seluruh blok 2-2 bergeser kompak ke arah bola (ball-oriented shifting).',
                    'Hasil Akhir: #4 memotong umpan tiang kedua dan mengamankan area gawang.',
                ],
            ];
        }

        if (str_contains($slug, 'recovery') || str_contains($slug, 'transition')) {
            return [
                [
                    ['t' => 0.0, 'ball' => [66, 46], 'team' => [[10, 50, 'GK'], [44, 52, '4'], [68, 26, '34'], [68, 72, '10'], [74, 48, '12']], 'opp' => [[90, 50, 'L1'], [66, 46, 'L2'], [58, 22, 'L3'], [58, 78, 'L4'], [48, 50, 'L5']]],
                    ['t' => 0.25, 'ball' => [48, 24], 'team' => [[10, 50, 'GK'], [36, 44, '4'], [54, 28, '34'], [54, 68, '10'], [62, 48, '12']], 'opp' => [[90, 50, 'L1'], [56, 46, 'L2'], [48, 24, 'L3'], [48, 76, 'L4'], [42, 50, 'L5']]],
                    ['t' => 0.50, 'ball' => [34, 24], 'team' => [[10, 50, 'GK'], [26, 36, '4'], [42, 32, '34'], [40, 62, '10'], [48, 48, '12']], 'opp' => [[90, 50, 'L1'], [48, 46, 'L2'], [34, 24, 'L3'], [36, 74, 'L4'], [34, 50, 'L5']]],
                    ['t' => 0.75, 'ball' => [28, 32], 'team' => [[10, 48, 'GK'], [24, 34, '4'], [34, 38, '34'], [32, 60, '10'], [40, 48, '12']], 'opp' => [[90, 50, 'L1'], [44, 46, 'L2'], [28, 28, 'L3'], [32, 72, 'L4'], [32, 50, 'L5']]],
                    ['t' => 1.0, 'ball' => [36, 44], 'team' => [[10, 50, 'GK'], [24, 36, '4'], [34, 38, '34'], [32, 60, '10'], [40, 48, '12']], 'opp' => [[90, 50, 'L1'], [44, 46, 'L2'], [30, 28, 'L3'], [34, 72, 'L4'], [34, 50, 'L5']]],
                ],
                [
                    ['fromT' => 0.05, 'toT' => 0.25, 'type' => 'pass', 'x1' => 66, 'y1' => 46, 'x2' => 48, 'y2' => 24],
                    ['fromT' => 0.15, 'toT' => 0.75, 'type' => 'move', 'x1' => 44, 'y1' => 52, 'x2' => 24, 'y2' => 34],
                    ['fromT' => 0.15, 'toT' => 0.75, 'type' => 'move', 'x1' => 68, 'y1' => 72, 'x2' => 32, 'y2' => 60],
                    ['fromT' => 0.75, 'toT' => 1.0, 'type' => 'pass', 'x1' => 24, 'y1' => 34, 'x2' => 36, 'y2' => 44],
                ],
                [
                    ['x' => 18, 'y' => 22, 'w' => 28, 'h' => 56, 'label' => 'Goal-Side Recovery Zone'],
                ],
                [
                    "Posisi Awal: Tim kehilangan bola di area tengah saat melakukan {$title}.",
                    'Pergerakan Lawan: Lawan langsung mengalirkan bola cepat ke sayap (L3) untuk counter attack.',
                    'Reaksi Bertahan: #4 menunda laju bola sambil #34, #10, dan #12 sprint recovery ke posisi goal-side.',
                    'Perubahan Posisi: Keempat pemain kembali ke zona pertahanan sebelum bola masuk D-box.',
                    'Hasil Akhir: Serangan balik lawan gagal dan bola direbut kembali oleh #4.',
                ],
            ];
        }

        // Default: Zonal / 3-1 / Diamond 1-2-1 / Mid Block / Covering / Pivot Defense
        return [
            [
                ['t' => 0.0, 'ball' => [62, 50], 'team' => [[10, 50, 'GK'], [24, 50, '4'], [38, 26, '34'], [38, 74, '10'], [50, 50, '12']], 'opp' => [[90, 50, 'L1'], [62, 50, 'L2'], [56, 20, 'L3'], [56, 80, 'L4'], [34, 50, 'L5']]],
                ['t' => 0.25, 'ball' => [56, 20], 'team' => [[10, 50, 'GK'], [26, 44, '4'], [46, 24, '34'], [36, 62, '10'], [46, 38, '12']], 'opp' => [[90, 50, 'L1'], [60, 46, 'L2'], [56, 20, 'L3'], [54, 76, 'L4'], [32, 46, 'L5']]],
                ['t' => 0.50, 'ball' => [44, 22], 'team' => [[10, 48, 'GK'], [28, 40, '4'], [44, 24, '34'], [34, 56, '10'], [44, 34, '12']], 'opp' => [[90, 50, 'L1'], [58, 46, 'L2'], [44, 22, 'L3'], [50, 72, 'L4'], [32, 42, 'L5']]],
                ['t' => 0.75, 'ball' => [34, 40], 'team' => [[10, 48, 'GK'], [30, 40, '4'], [42, 26, '34'], [34, 54, '10'], [42, 34, '12']], 'opp' => [[90, 50, 'L1'], [56, 48, 'L2'], [44, 24, 'L3'], [48, 70, 'L4'], [32, 42, 'L5']]],
                ['t' => 1.0, 'ball' => [46, 46], 'team' => [[10, 50, 'GK'], [32, 42, '4'], [44, 28, '34'], [36, 56, '10'], [44, 36, '12']], 'opp' => [[90, 50, 'L1'], [56, 50, 'L2'], [46, 26, 'L3'], [50, 70, 'L4'], [34, 44, 'L5']]],
            ],
            [
                ['fromT' => 0.05, 'toT' => 0.25, 'type' => 'pass', 'x1' => 62, 'y1' => 50, 'x2' => 56, 'y2' => 20],
                ['fromT' => 0.25, 'toT' => 0.50, 'type' => 'move', 'x1' => 56, 'y1' => 20, 'x2' => 44, 'y2' => 22],
                ['fromT' => 0.25, 'toT' => 0.75, 'type' => 'move', 'x1' => 38, 'y1' => 74, 'x2' => 34, 'y2' => 54],
                ['fromT' => 0.50, 'toT' => 0.75, 'type' => 'pass', 'x1' => 44, 'y1' => 22, 'x2' => 32, 'y2' => 42],
                ['fromT' => 0.75, 'toT' => 1.0, 'type' => 'pass', 'x1' => 30, 'y1' => 40, 'x2' => 46, 'y2' => 46],
            ],
            [
                ['x' => 22, 'y' => 20, 'w' => 30, 'h' => 60, 'label' => 'Defensive Control Zone'],
            ],
            [
                "Posisi Awal: Pemain bertahan membentuk struktur {$title} menjaga zona tengah.",
                'Pergerakan Lawan: Lawan mengumpan ke sisi flank atas (L3) untuk mencari celah ke Pivot (L5).',
                'Reaksi Bertahan: #34 menekan pembawa bola, sementara #12 dan #10 menutup jalur umpan dalam.',
                'Perubahan Posisi: Anchor (#4) melakukan fronting di depan Pivot lawan untuk memotong umpan.',
                'Hasil Akhir: #4 memotong umpan ke Pivot lawan dan menguasai bola kembali.',
            ],
        ];
    }
}
