<?php

namespace Database\Seeders;

use App\Models\TacticalPlay;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TacticalPlaybookSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            // 1. Attacking Formation
            ['Attacking Formation', 'Formasi 3-1', 'Beginner', 'Pivot', 'Ball Control & Pivot Target', 'Formasi klasik dengan 1 Anchor, 2 Flank, dan 1 Pivot murni sebagai pemantul di area pertahanan lawan.'],
            ['Attacking Formation', 'Formasi 2-2 (Box)', 'Beginner', 'Semua Posisi', 'Keseimbangan Lini', 'Dua pemain bertahan sejajar dan dua pemain depan sejajar membentuk kotak untuk menjaga keseimbangan serangan dan pertahanan.'],
            ['Attacking Formation', 'Formasi 4-0', 'Pro', 'Semua Posisi', 'Rotasi & Ruang Kosong', 'Empat pemain outfield sejajar tanpa pivot murni, mengandalkan rotasi konstan untuk membongkar man-to-man marking.'],
            ['Attacking Formation', 'Diamond 1-2-1', 'Beginner', 'Semua Posisi', 'Segitiga Umpan', 'Penempatan pemain membentuk berlian agar pembawa bola selalu memiliki minimal dua sudut umpan segitiga.'],
            ['Attacking Formation', 'Formasi 1-3', 'Intermediate', 'Anchor', 'Menyerang Agresif', 'Satu Anchor menjaga kedalaman sementara tiga pemain menyerang menekan di area sepertiga akhir lawan.'],

            // 2. Attacking Patterns
            ['Attacking Patterns', 'Paralela', 'Intermediate', 'Flank', 'Menciptakan 2v1 di Sisi Lapangan', 'Kombinasi dua pemain dengan umpan sejajar garis samping ke ruang kosong di belakang defender yang fokus menjaga pembawa bola.'],
            ['Attacking Patterns', 'Diagonal Movement', 'Intermediate', 'Flank', 'Menembus Lini Tengah', 'Pergerakan menyilang dari sisi sayap ke tengah (atau sebaliknya) untuk menerima umpan terobosan diagonal.'],
            ['Attacking Patterns', 'Overlap', 'Intermediate', 'Anchor', 'Unggul Jumlah di Flank', 'Pembawa bola memotong ke dalam sementara rekan berlari memutar di belakangnya untuk menerima umpan di sisi luar.'],
            ['Attacking Patterns', 'Wall Pass', 'Beginner', 'Pivot', 'Melewati Pressing Cepat', 'Umpan cepat satu-dua (give & go) menggunakan Pivot sebagai dinding pemantul untuk melewati penjagaan ketat.'],
            ['Attacking Patterns', 'Pivot Combination', 'Intermediate', 'Pivot', 'Penyelesaian dari Pivot', 'Mengalirkan bola ke kaki Pivot untuk menahan bola lalu memantulkan ke flank yang datang dari lini kedua.'],
            ['Attacking Patterns', 'Positional Rotation', 'Pro', 'Semua Posisi', 'Membingungkan Marking Lawan', 'Pertukaran posisi terstruktur antar 3-4 pemain untuk memaksa defender lawan melakukan switch marking.'],
            ['Attacking Patterns', 'Third-Man Combination', 'Pro', 'Semua Posisi', 'Membuka Ruang Tersembunyi', 'Pemain A mengumpan ke Pemain B yang langsung memantulkan ke Pemain C yang berlari dari blind-side.'],
            ['Attacking Patterns', 'Second Post Attack', 'Beginner', 'Pivot', 'Finishing Tiang Kedua', 'Serangan sisi sayap yang diakhiri umpan mendatar keras ke tiang kedua untuk tap-in mudah.'],
            ['Attacking Patterns', 'Switching Play', 'Intermediate', 'Anchor', 'Mengubah Arah Serangan', 'Memindahkan bola cepat dari sisi padat ke sisi lemah lawan untuk mengeksploitasi ruang terbuka.'],

            // 3. Defensive Systems
            ['Defensive Systems', 'Man-to-Man Marking', 'Beginner', 'Semua Posisi', 'Tekanan Individu Ketat', 'Setiap pemain bertanggung jawab menjaga satu pemain lawan secara ketat di area permainannya.'],
            ['Defensive Systems', 'Zonal Defense', 'Intermediate', 'Semua Posisi', 'Menutup Ruang Tengah', 'Pemain menjaga zona tertentu dan bergeser kompak mengikuti pergerakan bola (ball-oriented).'],
            ['Defensive Systems', 'High Press', 'Pro', 'Semua Posisi', 'Merebut Bola di Area Lawan', 'Tekanan agresif sejak dari garis pertahanan lawan untuk memaksa kesalahan build-up.'],
            ['Defensive Systems', 'Mid Block', 'Intermediate', 'Semua Posisi', 'Kontrol Tempo Tengah', 'Pertahanan dimulai dari garis tengah lapangan untuk menjebak lawan masuk ke area jebakan.'],
            ['Defensive Systems', 'Low Block', 'Beginner', 'Anchor', 'Melindungi Area Gawang', 'Bertahan rapat di area 10 meter di depan gawang untuk meminimalkan ruang tembak lawan.'],
            ['Defensive Systems', 'Defensive Rotation', 'Pro', 'Anchor', 'Menutup Celah Transisi', 'Rotasi dan cover berantai antar defender saat salah satu pemain terpancing keluar dari posisinya.'],
            ['Defensive Systems', 'Pressing Trap', 'Pro', 'Flank', 'Menjebak di Garis Samping', 'Mengarahkan bola lawan ke sisi garis samping lalu menutup seluruh sudut umpan dengan double-team.'],
            ['Defensive Systems', 'Mixed Defense', 'Pro', 'Anchor', 'Kombinasi Zona & Man-to-Man', 'Menjaga pivot berbahaya secara man-to-man sementara tiga pemain lain membentuk pertahanan zona.'],

            // 4. Transition Play
            ['Transition Play', 'Counter Attack', 'Beginner', 'Flank', 'Serangan Balik Kilat', 'Eksploitasi ruang kosong lawan dalam 3-5 detik pertama setelah merebut bola.'],
            ['Transition Play', 'Defensive Recovery', 'Beginner', 'Semua Posisi', 'Kembali ke Posisi Bertahan', 'Sprint cepat kembali ke belakang garis bola (goal-side) saat kehilangan penguasaan bola.'],
            ['Transition Play', 'Counter Pressing', 'Pro', 'Semua Posisi', 'Merebut Kembali Seketika', 'Menekan pembawa bola lawan dalam 3 detik pertama setelah kehilangan bola agar lawan gagal counter.'],
            ['Transition Play', 'Attacking Transition', 'Intermediate', 'Pivot', 'Kecepatan Build-Up Awal', 'Mengalirkan bola vertikal secepat mungkin dari kiper atau anchor menuju lini depan.'],
            ['Transition Play', 'Transition Cover', 'Intermediate', 'Anchor', 'Menjaga Keseimbangan Belakang', 'Satu pemain selalu berada di posisi safety/cover saat tim melakukan serangan penuh.'],

            // 5. Set-Piece
            ['Set-Piece', 'Kick-In Strategy', 'Beginner', 'Flank', 'Peluang dari Bola Mati Samping', 'Variasi pergerakan screen dan decoy saat kick-in untuk menciptakan tembakan bebas di depan kotak penalti.'],
            ['Set-Piece', 'Corner Kick', 'Beginner', 'Pivot', 'Eksekusi Sudut Lapangan', 'Kombinasi umpan tarik ke tepi D-box atau umpan langsung ke tiang dekat/tiang kedua.'],
            ['Set-Piece', 'Free Kick', 'Intermediate', 'Anchor', 'Eksekusi Tendangan Bebas', 'Pola wall-screen atau fake shot untuk menembus pagar betis lawan dari jarak dekat.'],
            ['Set-Piece', 'Penalty Kick', 'Beginner', 'Pivot', 'Konversi Penalti Maksimal', 'Teknik penempatan bola dan membaca gerakan kiper pada penalti 6 meter maupun second penalty 10 meter.'],
            ['Set-Piece', 'Goalkeeper Distribution', 'Intermediate', 'Kiper', 'Memulai Serangan dari Kiper', 'Lemparan cepat jarak jauh ke Pivot atau lemparan pendek untuk memancing pressing lawan.'],

            // 6. Advanced Tactics
            ['Advanced Tactics', 'Flying Goalkeeper', 'Pro', 'Kiper', 'Keunggulan 5 Pemain Outfield', 'Kiper ikut maju membantu serangan hingga garis tengah untuk menciptakan superioritas jumlah.'],
            ['Advanced Tactics', 'Power Play', 'Pro', 'Semua Posisi', 'Mengejar Ketertinggalan Gol', 'Mengganti kiper dengan pemain kelima (kiper terbang) untuk mengurung pertahanan lawan.'],
            ['Advanced Tactics', '5 vs 4 Attack', 'Pro', 'Semua Posisi', 'Sirkulasi Bola Power Play', 'Sirkulasi bola cepat berbentuk U atau box untuk memaksa 4 defender lawan kelelahan dan membuka tiang kedua.'],
            ['Advanced Tactics', '4 vs 5 Defense', 'Pro', 'Anchor', 'Bertahan Melawan Power Play', 'Bentuk pertahanan berlian/kotak rapat untuk menutup jalur umpan ke tiang kedua dan memblok tembakan luar.'],
            ['Advanced Tactics', 'Overload Attack', 'Intermediate', 'Flank', 'Menumpuk Pemain di Satu Sisi', 'Menempatkan 3 pemain di satu sisi lapangan untuk menciptakan kombinasi cepat sebelum switch ke sisi kosong.'],
            ['Advanced Tactics', 'Underload Defense', 'Pro', 'Anchor', 'Bertahan Saat Kalah Jumlah', 'Menunda serangan balik lawan (delay) sambil menutup jalur tengah agar rekan sempat melakukan recovery.'],
            ['Advanced Tactics', 'Pivot Hold-Up Play', 'Intermediate', 'Pivot', 'Menahan Bola di Garis Depan', 'Pivot melindungi bola membelakangi gawang untuk menunggu rekan naik membantu serangan.'],
            ['Advanced Tactics', 'Rotation to Overload', 'Pro', 'Semua Posisi', 'Rotasi Menuju Superioritas Sisi', 'Menggabungkan rotasi 4-0 dengan pergeseran mendadak untuk menciptakan situasi 3v2 di satu flank.'],
        ];

        foreach ($catalog as [$category, $title, $difficulty, $position, $objective, $overview]) {
            $slug = Str::slug($title);
            [$frames, $arrows, $steps] = $this->animationFor($slug, $category, $title);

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
                        'Meningkatkan koordinasi 5 pemain indoor dalam ruang sempit 20x40m.',
                        'Meminimalkan risiko kehilangan bola di area berbahaya.',
                    ],
                    'advantages' => [
                        'Membuka ruang gerak dan sudut umpan yang jelas.',
                        'Efektif untuk tempo permainan futsal indoor 5 vs 5.',
                    ],
                    'disadvantages' => [
                        'Membutuhkan komunikasi aktif dan timing yang presisi.',
                        'Rentan terhadap serangan balik jika eksekusi terburu-buru.',
                    ],
                    'when_to_use' => "Digunakan saat tim membutuhkan pola {$title} untuk menghadapi struktur lawan dan memaksimalkan peran {$position}.",
                    'common_mistakes' => [
                        'Jarak antar pemain terlalu rapat sehingga ruang umpan tertutup.',
                        'Terlambat melakukan pergerakan tanpa bola setelah melepas umpan.',
                    ],
                    'coaching_instructions' => [
                        'Pastikan pandangan selalu memindai posisi lawan sebelum menerima bola.',
                        'Gunakan kontrol telapak kaki (sole) agar bola siap diumpan atau ditembak.',
                    ],
                    'recommended_drills' => [
                        "Simulasi 5v5 Fokus {$title} (20 Menit)",
                        "Drill Kombinasi {$position} & Penyelesaian Akhir (15 Menit)",
                    ],
                    'steps' => $steps,
                    'frames' => $frames,
                    'arrows' => $arrows,
                ]
            );
        }
    }

    /**
     * @return array{0: array<int, mixed>, 1: array<int, mixed>, 2: array<int, string>}
     */
    private function animationFor(string $slug, string $category, string $title): array
    {
        return match (true) {
            $slug === 'formasi-2-2-box' => [
                [
                    ['t' => 0.0, 'ball' => [34, 30], 'team' => [[10, 50, 'GK'], [34, 30, '4'], [34, 70, '10'], [64, 30, '34'], [64, 70, '12']], 'opp' => [[90, 50, '1'], [50, 34, 'D1'], [50, 66, 'D2'], [74, 34, 'D3'], [74, 66, 'D4']]],
                    ['t' => 0.30, 'ball' => [34, 70], 'team' => [[10, 50, 'GK'], [36, 30, '4'], [34, 70, '10'], [64, 30, '34'], [62, 66, '12']], 'opp' => [[90, 50, '1'], [50, 38, 'D1'], [50, 68, 'D2'], [74, 36, 'D3'], [74, 66, 'D4']]],
                    ['t' => 0.60, 'ball' => [62, 66], 'team' => [[10, 50, 'GK'], [40, 32, '4'], [38, 70, '10'], [74, 38, '34'], [62, 66, '12']], 'opp' => [[90, 50, '1'], [52, 42, 'D1'], [52, 68, 'D2'], [75, 42, 'D3'], [74, 66, 'D4']]],
                    ['t' => 0.82, 'ball' => [78, 40], 'team' => [[10, 50, 'GK'], [42, 32, '4'], [40, 70, '10'], [78, 40, '34'], [64, 64, '12']], 'opp' => [[90, 50, '1'], [54, 44, 'D1'], [54, 68, 'D2'], [76, 44, 'D3'], [75, 64, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 48], 'team' => [[10, 50, 'GK'], [44, 32, '4'], [42, 70, '10'], [80, 40, '34'], [66, 64, '12']], 'opp' => [[90, 50, '1'], [56, 44, 'D1'], [56, 68, 'D2'], [78, 44, 'D3'], [76, 64, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.30, 'type' => 'pass', 'x1' => 34, 'y1' => 30, 'x2' => 34, 'y2' => 70],
                    ['fromT' => 0.30, 'toT' => 0.60, 'type' => 'pass', 'x1' => 34, 'y1' => 70, 'x2' => 62, 'y2' => 66],
                    ['fromT' => 0.35, 'toT' => 0.82, 'type' => 'move', 'x1' => 64, 'y1' => 30, 'x2' => 78, 'y2' => 40],
                    ['fromT' => 0.60, 'toT' => 0.82, 'type' => 'pass', 'x1' => 62, 'y1' => 66, 'x2' => 78, 'y2' => 40],
                    ['fromT' => 0.82, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 78, 'y1' => 40, 'x2' => 94, 'y2' => 48],
                ],
                [
                    'Bentuk 2-2 (Box): Dua pemain belakang (#4, #10) dan dua pemain depan (#34, #12) membentuk kotak sejajar.',
                    'Umpan Vertikal: #10 mengirim umpan ke #12 yang menjemput bola, sementara #34 memotong masuk ke tengah.',
                    'Finishing Kotak: #12 memantulkan bola ke #34 untuk tembakan langsung ke gawang.',
                ],
            ],

            $slug === 'formasi-4-0' || $slug === 'positional-rotation' => [
                [
                    ['t' => 0.0, 'ball' => [38, 36], 'team' => [[10, 50, 'GK'], [38, 36, '4'], [38, 64, '10'], [44, 16, '34'], [44, 84, '12']], 'opp' => [[90, 50, '1'], [52, 38, 'D1'], [52, 62, 'D2'], [62, 20, 'D3'], [62, 80, 'D4']]],
                    ['t' => 0.35, 'ball' => [46, 16], 'team' => [[10, 50, 'GK'], [52, 46, '4'], [38, 40, '10'], [46, 16, '34'], [40, 68, '12']], 'opp' => [[90, 50, '1'], [56, 44, 'D1'], [50, 44, 'D2'], [62, 20, 'D3'], [58, 72, 'D4']]],
                    ['t' => 0.72, 'ball' => [76, 48], 'team' => [[10, 50, 'GK'], [76, 48, '4'], [40, 36, '10'], [50, 18, '34'], [46, 76, '12']], 'opp' => [[90, 50, '1'], [72, 48, 'D1'], [54, 42, 'D2'], [64, 24, 'D3'], [62, 72, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 50], 'team' => [[10, 50, 'GK'], [78, 48, '4'], [42, 36, '10'], [52, 20, '34'], [50, 74, '12']], 'opp' => [[90, 50, '1'], [74, 48, 'D1'], [56, 42, 'D2'], [66, 26, 'D3'], [64, 70, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.35, 'type' => 'pass', 'x1' => 38, 'y1' => 36, 'x2' => 46, 'y2' => 16],
                    ['fromT' => 0.08, 'toT' => 0.72, 'type' => 'move', 'x1' => 38, 'y1' => 36, 'x2' => 76, 'y2' => 48],
                    ['fromT' => 0.35, 'toT' => 0.72, 'type' => 'pass', 'x1' => 46, 'y1' => 16, 'x2' => 76, 'y2' => 48],
                    ['fromT' => 0.72, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 76, 'y1' => 48, 'x2' => 94, 'y2' => 50],
                ],
                [
                    'Garis 4-0: Keempat pemain outfield berjajar tanpa pivot murni untuk menarik defender keluar.',
                    'Rotasi Sinkron: #4 mengumpan ke #34 lalu memotong masuk ke ruang tengah, sementara #10 & #12 berotasi mengisi posisi.',
                    'Terobosan Tengah: #34 mengirim umpan terobosan ke #4 yang bebas di tengah untuk menembak.',
                ],
            ],

            $slug === 'diamond-1-2-1' => [
                [
                    ['t' => 0.0, 'ball' => [28, 50], 'team' => [[10, 50, 'GK'], [28, 50, '4'], [48, 20, '34'], [48, 80, '10'], [68, 50, '12']], 'opp' => [[90, 50, '1'], [46, 50, 'D1'], [58, 28, 'D2'], [58, 72, 'D3'], [74, 50, 'D4']]],
                    ['t' => 0.30, 'ball' => [48, 20], 'team' => [[10, 50, 'GK'], [32, 46, '4'], [48, 20, '34'], [52, 76, '10'], [68, 48, '12']], 'opp' => [[90, 50, '1'], [48, 44, 'D1'], [58, 24, 'D2'], [60, 68, 'D3'], [74, 48, 'D4']]],
                    ['t' => 0.60, 'ball' => [68, 48], 'team' => [[10, 50, 'GK'], [36, 46, '4'], [54, 24, '34'], [72, 68, '10'], [68, 48, '12']], 'opp' => [[90, 50, '1'], [52, 44, 'D1'], [62, 26, 'D2'], [64, 62, 'D3'], [76, 48, 'D4']]],
                    ['t' => 0.82, 'ball' => [76, 68], 'team' => [[10, 50, 'GK'], [38, 46, '4'], [56, 26, '34'], [76, 68, '10'], [70, 46, '12']], 'opp' => [[90, 50, '1'], [54, 44, 'D1'], [64, 28, 'D2'], [68, 60, 'D3'], [78, 48, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 52], 'team' => [[10, 50, 'GK'], [40, 46, '4'], [58, 26, '34'], [78, 68, '10'], [72, 46, '12']], 'opp' => [[90, 50, '1'], [56, 44, 'D1'], [66, 28, 'D2'], [70, 60, 'D3'], [80, 48, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.30, 'type' => 'pass', 'x1' => 28, 'y1' => 50, 'x2' => 48, 'y2' => 20],
                    ['fromT' => 0.30, 'toT' => 0.60, 'type' => 'pass', 'x1' => 48, 'y1' => 20, 'x2' => 68, 'y2' => 48],
                    ['fromT' => 0.30, 'toT' => 0.82, 'type' => 'move', 'x1' => 48, 'y1' => 80, 'x2' => 76, 'y2' => 68],
                    ['fromT' => 0.60, 'toT' => 0.82, 'type' => 'pass', 'x1' => 68, 'y1' => 48, 'x2' => 76, 'y2' => 68],
                    ['fromT' => 0.82, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 76, 'y1' => 68, 'x2' => 94, 'y2' => 52],
                ],
                [
                    'Segitiga Berlian: Anchor (#4) di belakang membuka segitiga umpan ke #34 dan #10.',
                    'Kombinasi Ujung Berlian: Bola dialirkan ke ujung berlian (#12) sambil #10 naik menusuk.',
                    'Finishing Sisi Lemah: #12 mengirim umpan pendek ke #10 untuk tembakan keras.',
                ],
            ],

            $slug === 'formasi-1-3' => [
                [
                    ['t' => 0.0, 'ball' => [28, 50], 'team' => [[10, 50, 'GK'], [28, 50, '4'], [62, 20, '34'], [62, 80, '10'], [70, 50, '12']], 'opp' => [[90, 50, '1'], [52, 46, 'D1'], [66, 24, 'D2'], [66, 76, 'D3'], [76, 50, 'D4']]],
                    ['t' => 0.45, 'ball' => [70, 50], 'team' => [[10, 50, 'GK'], [32, 50, '4'], [72, 24, '34'], [70, 74, '10'], [70, 50, '12']], 'opp' => [[90, 50, '1'], [56, 48, 'D1'], [68, 28, 'D2'], [68, 70, 'D3'], [76, 50, 'D4']]],
                    ['t' => 0.78, 'ball' => [78, 28], 'team' => [[10, 50, 'GK'], [34, 50, '4'], [78, 28, '34'], [74, 70, '10'], [72, 50, '12']], 'opp' => [[90, 50, '1'], [60, 48, 'D1'], [72, 32, 'D2'], [70, 68, 'D3'], [78, 50, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 46], 'team' => [[10, 50, 'GK'], [36, 50, '4'], [80, 30, '34'], [76, 68, '10'], [74, 50, '12']], 'opp' => [[90, 50, '1'], [62, 48, 'D1'], [74, 34, 'D2'], [72, 66, 'D3'], [80, 50, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.45, 'type' => 'pass', 'x1' => 28, 'y1' => 50, 'x2' => 70, 'y2' => 50],
                    ['fromT' => 0.15, 'toT' => 0.78, 'type' => 'move', 'x1' => 62, 'y1' => 20, 'x2' => 78, 'y2' => 28],
                    ['fromT' => 0.45, 'toT' => 0.78, 'type' => 'pass', 'x1' => 70, 'y1' => 50, 'x2' => 78, 'y2' => 28],
                    ['fromT' => 0.78, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 78, 'y1' => 28, 'x2' => 94, 'y2' => 46],
                ],
                [
                    'Bentuk 1-3 Agresif: Anchor (#4) menjaga kedalaman sementara 3 penyerang (#34, #12, #10) menekan di depan.',
                    'Umpan Vertikal Langsung: #4 mengirim bola vertikal langsung ke Pivot (#12).',
                    'Eksekusi Cepat: #12 memantulkan ke #34 yang memotong ke dalam untuk menembak.',
                ],
            ],

            $slug === 'wall-pass' => [
                [
                    ['t' => 0.0, 'ball' => [28, 70], 'team' => [[10, 50, 'GK'], [20, 46, '4'], [28, 70, '10'], [32, 24, '34'], [52, 54, '12']], 'opp' => [[90, 50, '1'], [34, 68, 'D1'], [38, 26, 'D2'], [26, 46, 'D3'], [56, 52, 'D4']]],
                    ['t' => 0.30, 'ball' => [52, 54], 'team' => [[10, 50, 'GK'], [22, 46, '4'], [38, 74, '10'], [36, 24, '34'], [52, 54, '12']], 'opp' => [[90, 50, '1'], [36, 66, 'D1'], [40, 26, 'D2'], [28, 46, 'D3'], [56, 52, 'D4']]],
                    ['t' => 0.62, 'ball' => [70, 70], 'team' => [[10, 50, 'GK'], [28, 48, '4'], [70, 70, '10'], [46, 24, '34'], [54, 52, '12']], 'opp' => [[90, 50, '1'], [44, 66, 'D1'], [46, 28, 'D2'], [34, 48, 'D3'], [60, 54, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 54], 'team' => [[10, 50, 'GK'], [32, 48, '4'], [78, 68, '10'], [54, 24, '34'], [58, 50, '12']], 'opp' => [[90, 50, '1'], [52, 66, 'D1'], [52, 30, 'D2'], [40, 48, 'D3'], [66, 54, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.30, 'type' => 'pass', 'x1' => 28, 'y1' => 70, 'x2' => 52, 'y2' => 54],
                    ['fromT' => 0.12, 'toT' => 0.62, 'type' => 'move', 'x1' => 28, 'y1' => 70, 'x2' => 70, 'y2' => 70],
                    ['fromT' => 0.30, 'toT' => 0.62, 'type' => 'pass', 'x1' => 52, 'y1' => 54, 'x2' => 70, 'y2' => 70],
                    ['fromT' => 0.62, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 70, 'y1' => 70, 'x2' => 94, 'y2' => 54],
                ],
                [
                    'Full Press Lawan: Keempat pemain lawan menekan tinggi (D1, D2, D3, D4) sehingga area belakang mereka kosong.',
                    'Wall Pass 1-2: #10 yang ditekan D1 mengumpan ke Pivot (#12) lalu langsung sprint melewati pressing lawan.',
                    'Ruang Terbuka & Gol: #12 memantulkan bola 1-touch ke ruang kosong di belakang full press untuk diselesaikan #10.',
                ],
            ],

            $slug === 'overlap' => [
                [
                    ['t' => 0.0, 'ball' => [34, 52], 'team' => [[10, 50, 'GK'], [34, 52, '4'], [46, 74, '10'], [50, 24, '34'], [70, 48, '12']], 'opp' => [[90, 50, '1'], [48, 54, 'D1'], [58, 70, 'D2'], [64, 34, 'D3'], [74, 48, 'D4']]],
                    ['t' => 0.30, 'ball' => [46, 74], 'team' => [[10, 50, 'GK'], [36, 62, '4'], [46, 74, '10'], [52, 24, '34'], [72, 46, '12']], 'opp' => [[90, 50, '1'], [50, 56, 'D1'], [58, 68, 'D2'], [66, 34, 'D3'], [74, 46, 'D4']]],
                    ['t' => 0.62, 'ball' => [54, 56], 'team' => [[10, 50, 'GK'], [52, 84, '4'], [54, 56, '10'], [58, 26, '34'], [74, 44, '12']], 'opp' => [[90, 50, '1'], [56, 56, 'D1'], [62, 62, 'D2'], [68, 36, 'D3'], [76, 46, 'D4']]],
                    ['t' => 0.82, 'ball' => [76, 80], 'team' => [[10, 50, 'GK'], [76, 80, '4'], [56, 54, '10'], [64, 28, '34'], [76, 44, '12']], 'opp' => [[90, 50, '1'], [60, 54, 'D1'], [66, 58, 'D2'], [70, 36, 'D3'], [78, 46, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 52], 'team' => [[10, 50, 'GK'], [78, 78, '4'], [58, 54, '10'], [66, 28, '34'], [78, 44, '12']], 'opp' => [[90, 50, '1'], [62, 54, 'D1'], [68, 58, 'D2'], [72, 38, 'D3'], [80, 46, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.30, 'type' => 'pass', 'x1' => 34, 'y1' => 52, 'x2' => 46, 'y2' => 74],
                    ['fromT' => 0.30, 'toT' => 0.62, 'type' => 'move', 'x1' => 46, 'y1' => 74, 'x2' => 54, 'y2' => 56],
                    ['fromT' => 0.20, 'toT' => 0.82, 'type' => 'move', 'x1' => 34, 'y1' => 52, 'x2' => 76, 'y2' => 80],
                    ['fromT' => 0.62, 'toT' => 0.82, 'type' => 'pass', 'x1' => 54, 'y1' => 56, 'x2' => 76, 'y2' => 80],
                    ['fromT' => 0.82, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 76, 'y1' => 80, 'x2' => 94, 'y2' => 52],
                ],
                [
                    'Umpan ke Flank: Anchor (#4) mengumpan ke Flank Kiri (#10) lalu mulai berlari memutar di belakangnya.',
                    'Cut-Inside & Overlap: #10 menggiring memotong ke tengah memancing bek, sementara #4 overlap bebas di sisi luar.',
                    'Finishing Sisi Luar: #10 melepas umpan ke #4 yang menembak bebas dari sisi sayap.',
                ],
            ],

            $slug === 'second-post-attack' => [
                [
                    ['t' => 0.0, 'ball' => [54, 18], 'team' => [[10, 50, 'GK'], [38, 46, '4'], [54, 18, '34'], [58, 66, '10'], [70, 50, '12']], 'opp' => [[90, 50, '1'], [52, 46, 'D1'], [64, 22, 'D2'], [68, 58, 'D3'], [74, 42, 'D4']]],
                    ['t' => 0.45, 'ball' => [82, 14], 'team' => [[10, 50, 'GK'], [44, 48, '4'], [82, 14, '34'], [76, 66, '10'], [76, 46, '12']], 'opp' => [[90, 50, '1'], [58, 46, 'D1'], [76, 20, 'D2'], [76, 54, 'D3'], [80, 38, 'D4']]],
                    ['t' => 0.78, 'ball' => [84, 62], 'team' => [[10, 50, 'GK'], [48, 48, '4'], [84, 16, '34'], [84, 62, '10'], [78, 44, '12']], 'opp' => [[90, 50, '1'], [62, 46, 'D1'], [80, 22, 'D2'], [78, 52, 'D3'], [82, 38, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 56], 'team' => [[10, 50, 'GK'], [50, 48, '4'], [84, 18, '34'], [86, 62, '10'], [80, 44, '12']], 'opp' => [[90, 50, '1'], [64, 46, 'D1'], [82, 24, 'D2'], [80, 52, 'D3'], [84, 40, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.45, 'type' => 'move', 'x1' => 54, 'y1' => 18, 'x2' => 82, 'y2' => 14],
                    ['fromT' => 0.15, 'toT' => 0.78, 'type' => 'move', 'x1' => 58, 'y1' => 66, 'x2' => 84, 'y2' => 62],
                    ['fromT' => 0.45, 'toT' => 0.78, 'type' => 'pass', 'x1' => 82, 'y1' => 14, 'x2' => 84, 'y2' => 62],
                    ['fromT' => 0.78, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 84, 'y1' => 62, 'x2' => 94, 'y2' => 56],
                ],
                [
                    'Dribble Sayap: Flank Kanan (#34) menusuk cepat hingga garis akhir (byline).',
                    'Lari Tiang Dua: Flank Kiri (#10) sprint masuk ke tiang kedua membelakangi bek lawan.',
                    'Tap-In Tiang Kedua: #34 melepas umpan mendatar melintasi mulut gawang ke #10 untuk tap-in.',
                ],
            ],

            $slug === 'switching-play' => [
                [
                    ['t' => 0.0, 'ball' => [46, 80], 'team' => [[10, 50, 'GK'], [34, 62, '4'], [46, 80, '10'], [58, 72, '12'], [48, 18, '34']], 'opp' => [[90, 50, '1'], [48, 74, 'D1'], [52, 58, 'D2'], [64, 70, 'D3'], [66, 46, 'D4']]],
                    ['t' => 0.35, 'ball' => [34, 62], 'team' => [[10, 50, 'GK'], [34, 62, '4'], [48, 78, '10'], [60, 70, '12'], [64, 18, '34']], 'opp' => [[90, 50, '1'], [48, 70, 'D1'], [52, 56, 'D2'], [64, 68, 'D3'], [68, 44, 'D4']]],
                    ['t' => 0.72, 'ball' => [72, 18], 'team' => [[10, 50, 'GK'], [38, 56, '4'], [52, 74, '10'], [66, 62, '12'], [72, 18, '34']], 'opp' => [[90, 50, '1'], [52, 64, 'D1'], [58, 48, 'D2'], [68, 60, 'D3'], [72, 34, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 44], 'team' => [[10, 50, 'GK'], [40, 54, '4'], [54, 72, '10'], [70, 58, '12'], [76, 22, '34']], 'opp' => [[90, 50, '1'], [54, 62, 'D1'], [62, 44, 'D2'], [70, 58, 'D3'], [74, 32, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.35, 'type' => 'pass', 'x1' => 46, 'y1' => 80, 'x2' => 34, 'y2' => 62],
                    ['fromT' => 0.15, 'toT' => 0.72, 'type' => 'move', 'x1' => 48, 'y1' => 18, 'x2' => 72, 'y2' => 18],
                    ['fromT' => 0.35, 'toT' => 0.72, 'type' => 'pass', 'x1' => 34, 'y1' => 62, 'x2' => 72, 'y2' => 18],
                    ['fromT' => 0.72, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 72, 'y1' => 18, 'x2' => 94, 'y2' => 44],
                ],
                [
                    'Pancing Sisi Padat: Tim menumpuk bola di sisi bawah untuk menarik seluruh blok lawan.',
                    'Switch Diagonal Cepat: Bola dikirim kembali ke #4 lalu langsung dipindah diagonal ke #34 di sisi lemah.',
                    'Eksploitasi Ruang Terbuka: #34 menerima bola bebas tanpa kawalan dan langsung menembak.',
                ],
            ],

            $slug === 'counter-attack' || $slug === 'attacking-transition' => [
                [
                    ['t' => 0.0, 'ball' => [22, 62], 'team' => [[10, 50, 'GK'], [22, 62, '4'], [30, 32, '34'], [28, 76, '10'], [46, 48, '12']], 'opp' => [[90, 50, '1'], [40, 62, 'D1'], [48, 38, 'D2'], [62, 54, 'D3'], [58, 70, 'D4']]],
                    ['t' => 0.42, 'ball' => [54, 28], 'team' => [[10, 50, 'GK'], [36, 56, '4'], [54, 28, '34'], [56, 70, '10'], [70, 44, '12']], 'opp' => [[90, 50, '1'], [48, 56, 'D1'], [56, 42, 'D2'], [68, 50, 'D3'], [64, 66, 'D4']]],
                    ['t' => 0.76, 'ball' => [80, 62], 'team' => [[10, 50, 'GK'], [44, 54, '4'], [72, 26, '34'], [80, 62, '10'], [78, 42, '12']], 'opp' => [[90, 50, '1'], [56, 52, 'D1'], [66, 44, 'D2'], [76, 48, 'D3'], [72, 62, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 52], 'team' => [[10, 50, 'GK'], [46, 54, '4'], [74, 28, '34'], [82, 60, '10'], [80, 42, '12']], 'opp' => [[90, 50, '1'], [60, 52, 'D1'], [68, 44, 'D2'], [78, 48, 'D3'], [74, 60, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.42, 'type' => 'pass', 'x1' => 22, 'y1' => 62, 'x2' => 54, 'y2' => 28],
                    ['fromT' => 0.10, 'toT' => 0.76, 'type' => 'move', 'x1' => 28, 'y1' => 76, 'x2' => 80, 'y2' => 62],
                    ['fromT' => 0.42, 'toT' => 0.76, 'type' => 'pass', 'x1' => 54, 'y1' => 28, 'x2' => 80, 'y2' => 62],
                    ['fromT' => 0.76, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 80, 'y1' => 62, 'x2' => 94, 'y2' => 52],
                ],
                [
                    'Rebut Bola & Transisi: #4 memotong serangan lawan dan langsung melihat ruang kosong di depan.',
                    'Sprint 3v2: #34 dan #10 berlari cepat mengisi dua jalur sayap sebelum lawan sempat turun.',
                    'Penyelesaian Kilat: Umpan silang dari #34 diselesaikan oleh #10 dalam hitungan detik.',
                ],
            ],

            $slug === 'goalkeeper-distribution' => [
                [
                    ['t' => 0.0, 'ball' => [12, 50], 'team' => [[12, 50, 'GK'], [28, 32, '4'], [28, 68, '10'], [56, 20, '34'], [72, 42, '12']], 'opp' => [[90, 50, '1'], [42, 34, 'D1'], [42, 66, 'D2'], [64, 30, 'D3'], [76, 48, 'D4']]],
                    ['t' => 0.50, 'ball' => [74, 38], 'team' => [[12, 50, 'GK'], [32, 36, '4'], [34, 64, '10'], [72, 22, '34'], [74, 38, '12']], 'opp' => [[90, 50, '1'], [46, 36, 'D1'], [46, 64, 'D2'], [68, 32, 'D3'], [78, 46, 'D4']]],
                    ['t' => 0.80, 'ball' => [80, 60], 'team' => [[12, 50, 'GK'], [36, 38, '4'], [74, 62, '10'], [76, 24, '34'], [76, 38, '12']], 'opp' => [[90, 50, '1'], [50, 38, 'D1'], [58, 60, 'D2'], [72, 34, 'D3'], [80, 44, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 54], 'team' => [[12, 50, 'GK'], [38, 38, '4'], [80, 60, '10'], [78, 26, '34'], [78, 38, '12']], 'opp' => [[90, 50, '1'], [52, 38, 'D1'], [62, 60, 'D2'], [74, 36, 'D3'], [82, 44, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.50, 'type' => 'pass', 'x1' => 12, 'y1' => 50, 'x2' => 74, 'y2' => 38],
                    ['fromT' => 0.50, 'toT' => 0.80, 'type' => 'pass', 'x1' => 74, 'y1' => 38, 'x2' => 80, 'y2' => 60],
                    ['fromT' => 0.80, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 80, 'y1' => 60, 'x2' => 94, 'y2' => 54],
                ],
                [
                    'Distribusi Kiper: Kiper (#20) melihat lawan melakukan pressing tinggi dan melempar bola jauh ke Pivot (#12).',
                    'Kontrol & Pantulan: #12 menahan bola lalu memantulkan ke #10 yang naik membantu.',
                    'Penyelesaian: #10 menembak langsung ke sudut bawah gawang.',
                ],
            ],

            $slug === 'penalty-kick' => [
                [
                    ['t' => 0.0, 'ball' => [80, 50], 'team' => [[10, 50, 'GK'], [56, 30, '4'], [56, 70, '10'], [58, 50, '34'], [74, 52, '12']], 'opp' => [[94, 50, '1'], [54, 20, 'D1'], [54, 80, 'D2'], [50, 38, 'D3'], [50, 62, 'D4']]],
                    ['t' => 0.50, 'ball' => [80, 50], 'team' => [[10, 50, 'GK'], [56, 30, '4'], [56, 70, '10'], [58, 50, '34'], [79, 51, '12']], 'opp' => [[94, 47, '1'], [54, 20, 'D1'], [54, 80, 'D2'], [50, 38, 'D3'], [50, 62, 'D4']]],
                    ['t' => 1.0, 'ball' => [96, 58], 'team' => [[10, 50, 'GK'], [56, 30, '4'], [56, 70, '10'], [58, 50, '34'], [80, 51, '12']], 'opp' => [[94, 44, '1'], [54, 20, 'D1'], [54, 80, 'D2'], [50, 38, 'D3'], [50, 62, 'D4']]],
                ],
                [
                    ['fromT' => 0.10, 'toT' => 0.50, 'type' => 'move', 'x1' => 74, 'y1' => 52, 'x2' => 79, 'y2' => 51],
                    ['fromT' => 0.52, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 80, 'y1' => 50, 'x2' => 96, 'y2' => 58],
                ],
                [
                    'Persiapan Titik 6m: Eksekutor (#12) mengambil ancang-ancang sambil membaca posisi kiper.',
                    'Gerakan Tipuan: #12 mengarahkan pandangan ke sudut atas untuk mengecoh kiper lawan.',
                    'Eksekusi Akurat: Bola ditembakkan keras mendatar ke sudut berlawanan.',
                ],
            ],

            $slug === 'paralela' => [
                [
                    ['t' => 0.0, 'ball' => [23, 44], 'team' => [[10, 50, 'GK'], [23, 44, '4'], [27, 82, '10'], [28, 16, '34'], [72, 16, '12']], 'opp' => [[90, 50, '1'], [34, 68, 'D1'], [38, 44, 'D2'], [48, 36, 'D3'], [76, 34, 'D4']]],
                    ['t' => 0.22, 'ball' => [27, 82], 'team' => [[10, 50, 'GK'], [25, 47, '4'], [27, 82, '10'], [30, 16, '34'], [74, 18, '12']], 'opp' => [[90, 50, '1'], [35, 66, 'D1'], [40, 48, 'D2'], [50, 40, 'D3'], [76, 42, 'D4']]],
                    ['t' => 0.42, 'ball' => [36, 82], 'team' => [[10, 50, 'GK'], [28, 50, '4'], [36, 82, '10'], [34, 18, '34'], [76, 20, '12']], 'opp' => [[90, 50, '1'], [38, 68, 'D1'], [42, 52, 'D2'], [52, 44, 'D3'], [75, 52, 'D4']]],
                    ['t' => 0.62, 'ball' => [62, 74], 'team' => [[10, 50, 'GK'], [46, 66, '4'], [40, 82, '10'], [38, 20, '34'], [80, 24, '12']], 'opp' => [[90, 50, '1'], [41, 70, 'D1'], [46, 56, 'D2'], [56, 48, 'D3'], [74, 62, 'D4']]],
                    ['t' => 0.78, 'ball' => [64, 74], 'team' => [[10, 50, 'GK'], [64, 74, '4'], [42, 82, '10'], [42, 22, '34'], [84, 28, '12']], 'opp' => [[90, 50, '1'], [44, 72, 'D1'], [50, 58, 'D2'], [60, 52, 'D3'], [74, 67, 'D4']]],
                    ['t' => 0.90, 'ball' => [84, 28], 'team' => [[10, 50, 'GK'], [66, 73, '4'], [44, 80, '10'], [46, 24, '34'], [84, 28, '12']], 'opp' => [[90, 50, '1'], [46, 72, 'D1'], [53, 60, 'D2'], [64, 54, 'D3'], [75, 67, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 46], 'team' => [[10, 50, 'GK'], [68, 72, '4'], [46, 80, '10'], [48, 24, '34'], [85, 30, '12']], 'opp' => [[90, 50, '1'], [48, 72, 'D1'], [55, 60, 'D2'], [66, 56, 'D3'], [76, 66, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.22, 'type' => 'pass', 'x1' => 23, 'y1' => 44, 'x2' => 27, 'y2' => 82],
                    ['fromT' => 0.24, 'toT' => 0.42, 'type' => 'move', 'x1' => 27, 'y1' => 82, 'x2' => 36, 'y2' => 82],
                    ['fromT' => 0.42, 'toT' => 0.62, 'type' => 'pass', 'x1' => 36, 'y1' => 82, 'x2' => 64, 'y2' => 74],
                    ['fromT' => 0.46, 'toT' => 0.78, 'type' => 'move', 'x1' => 28, 'y1' => 50, 'x2' => 64, 'y2' => 74],
                    ['fromT' => 0.78, 'toT' => 0.90, 'type' => 'pass', 'x1' => 64, 'y1' => 74, 'x2' => 84, 'y2' => 28],
                    ['fromT' => 0.90, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 84, 'y1' => 28, 'x2' => 94, 'y2' => 46],
                ],
                [
                    'Ball Possession: Anchor (#4) mengumpan ke Flank (#10) di sisi bawah lapangan.',
                    'Ball-First Parallel Pass: Flank (#10) menggiring bola lalu mengirim parallel pass ke ruang kosong sebelum #4 berlari.',
                    'Finishing Tiang Dua: D4 menutup tembakan #4, sehingga #4 mengoper ke Pivot (#12) yang bebas di tiang kedua.',
                ],
            ],

            $slug === 'formasi-3-1' => [
                [
                    ['t' => 0.0, 'ball' => [32, 50], 'team' => [[10, 50, 'GK'], [32, 50, '4'], [48, 22, '34'], [48, 78, '10'], [72, 50, '12']], 'opp' => [[90, 50, '1'], [48, 50, 'D1'], [58, 28, 'D2'], [58, 72, 'D3'], [76, 50, 'D4']]],
                    ['t' => 0.30, 'ball' => [54, 22], 'team' => [[10, 50, 'GK'], [36, 50, '4'], [54, 22, '34'], [52, 76, '10'], [74, 48, '12']], 'opp' => [[90, 50, '1'], [50, 44, 'D1'], [60, 26, 'D2'], [60, 68, 'D3'], [77, 48, 'D4']]],
                    ['t' => 0.60, 'ball' => [74, 48], 'team' => [[10, 50, 'GK'], [42, 52, '4'], [58, 24, '34'], [66, 70, '10'], [74, 48, '12']], 'opp' => [[90, 50, '1'], [54, 46, 'D1'], [64, 28, 'D2'], [64, 64, 'D3'], [78, 48, 'D4']]],
                    ['t' => 0.82, 'ball' => [74, 68], 'team' => [[10, 50, 'GK'], [46, 52, '4'], [62, 26, '34'], [74, 68, '10'], [75, 46, '12']], 'opp' => [[90, 50, '1'], [58, 48, 'D1'], [66, 30, 'D2'], [68, 60, 'D3'], [80, 48, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 52], 'team' => [[10, 50, 'GK'], [48, 52, '4'], [64, 28, '34'], [76, 68, '10'], [76, 46, '12']], 'opp' => [[90, 50, '1'], [60, 48, 'D1'], [68, 32, 'D2'], [70, 60, 'D3'], [81, 48, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.30, 'type' => 'pass', 'x1' => 32, 'y1' => 50, 'x2' => 54, 'y2' => 22],
                    ['fromT' => 0.30, 'toT' => 0.60, 'type' => 'pass', 'x1' => 54, 'y1' => 22, 'x2' => 74, 'y2' => 48],
                    ['fromT' => 0.30, 'toT' => 0.82, 'type' => 'move', 'x1' => 48, 'y1' => 78, 'x2' => 74, 'y2' => 68],
                    ['fromT' => 0.60, 'toT' => 0.82, 'type' => 'pass', 'x1' => 74, 'y1' => 48, 'x2' => 74, 'y2' => 68],
                    ['fromT' => 0.82, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 74, 'y1' => 68, 'x2' => 94, 'y2' => 52],
                ],
                [
                    'Posisi 3-1: Anchor (#4) di belakang mengalirkan bola ke Flank Kanan (#34).',
                    'Umpan ke Pivot: #34 mengirim bola ke Pivot (#12) di garis depan, sementara Flank Kiri (#10) sprint mencari ruang.',
                    'Lay-Off & Finishing: Pivot (#12) memantulkan bola ke #10 yang langsung melepaskan shooting ke gawang.',
                ],
            ],

            $category === 'Defensive Systems' => [
                [
                    ['t' => 0.0, 'ball' => [68, 50], 'team' => [[10, 50, 'GK'], [26, 50, '4'], [38, 26, '34'], [38, 74, '10'], [52, 50, '12']], 'opp' => [[90, 50, '1'], [68, 50, 'D2'], [62, 22, 'D3'], [62, 78, 'D4'], [48, 48, 'D5']]],
                    ['t' => 0.5, 'ball' => [60, 22], 'team' => [[10, 50, 'GK'], [28, 42, '4'], [46, 24, '34'], [36, 62, '10'], [48, 36, '12']], 'opp' => [[90, 50, '1'], [66, 44, 'D2'], [60, 22, 'D3'], [62, 74, 'D4'], [46, 40, 'D5']]],
                    ['t' => 1.0, 'ball' => [54, 24], 'team' => [[10, 50, 'GK'], [30, 40, '4'], [54, 24, '34'], [38, 58, '10'], [52, 34, '12']], 'opp' => [[90, 50, '1'], [66, 46, 'D2'], [58, 24, 'D3'], [62, 72, 'D4'], [48, 42, 'D5']]],
                ],
                [
                    ['fromT' => 0.05, 'toT' => 0.5, 'type' => 'move', 'x1' => 38, 'y1' => 26, 'x2' => 54, 'y2' => 24],
                    ['fromT' => 0.2, 'toT' => 0.9, 'type' => 'move', 'x1' => 38, 'y1' => 74, 'x2' => 38, 'y2' => 58],
                ],
                [
                    "Organisasi Awal: Tim menempati bentuk {$title} dengan jarak antar lini rapat.",
                    'Pergeseran Bola: Saat bola bergerak ke sisi sayap, pemain terdekat melakukan pressing dan lini kedua meng-cover tengah.',
                    'Merebut Bola: Sudut umpan tengah tertutup sehingga lawan terjebak di garis samping.',
                ],
            ],

            $category === 'Set-Piece' => [
                [
                    ['t' => 0.0, 'ball' => [88, 12], 'team' => [[12, 50, 'GK'], [58, 46, '4'], [88, 12, '10'], [74, 34, '34'], [82, 62, '12']], 'opp' => [[90, 50, '1'], [76, 26, 'D1'], [72, 46, 'D2'], [80, 58, 'D3'], [66, 62, 'D4']]],
                    ['t' => 0.55, 'ball' => [66, 44], 'team' => [[12, 50, 'GK'], [66, 44, '4'], [84, 18, '10'], [78, 48, '34'], [84, 58, '12']], 'opp' => [[90, 50, '1'], [76, 28, 'D1'], [72, 48, 'D2'], [82, 56, 'D3'], [68, 60, 'D4']]],
                    ['t' => 1.0, 'ball' => [94, 48], 'team' => [[12, 50, 'GK'], [68, 44, '4'], [84, 20, '10'], [78, 52, '34'], [86, 56, '12']], 'opp' => [[90, 50, '1'], [78, 30, 'D1'], [74, 48, 'D2'], [83, 56, 'D3'], [70, 60, 'D4']]],
                ],
                [
                    ['fromT' => 0.05, 'toT' => 0.55, 'type' => 'pass', 'x1' => 88, 'y1' => 12, 'x2' => 66, 'y2' => 44],
                    ['fromT' => 0.2, 'toT' => 0.7, 'type' => 'move', 'x1' => 74, 'y1' => 34, 'x2' => 78, 'y2' => 48],
                    ['fromT' => 0.55, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 66, 'y1' => 44, 'x2' => 94, 'y2' => 48],
                ],
                [
                    "Persiapan Bola Mati: Pemain menempati posisi awal {$title} dengan satu eksekutor.",
                    'Pergerakan Screen/Decoy: Pemain depan membuka ruang tembak untuk penembak dari lini kedua.',
                    'Eksekusi Cepat: Bola dilepas ke area tembak dan diselesaikan dengan tendangan terarah.',
                ],
            ],

            $category === 'Advanced Tactics' => [
                [
                    ['t' => 0.0, 'ball' => [48, 50], 'team' => [[48, 50, 'GK'], [62, 22, '4'], [62, 78, '10'], [82, 24, '34'], [82, 76, '12']], 'opp' => [[90, 50, '1'], [74, 40, 'D1'], [74, 60, 'D2'], [82, 46, 'D3'], [82, 54, 'D4']]],
                    ['t' => 0.45, 'ball' => [66, 20], 'team' => [[54, 48, 'GK'], [66, 20, '4'], [64, 76, '10'], [86, 22, '34'], [84, 72, '12']], 'opp' => [[90, 50, '1'], [74, 34, 'D1'], [74, 56, 'D2'], [82, 42, 'D3'], [82, 56, 'D4']]],
                    ['t' => 0.80, 'ball' => [86, 64], 'team' => [[56, 48, 'GK'], [68, 22, '4'], [66, 74, '10'], [86, 24, '34'], [86, 64, '12']], 'opp' => [[90, 50, '1'], [76, 36, 'D1'], [76, 56, 'D2'], [83, 42, 'D3'], [83, 58, 'D4']]],
                    ['t' => 1.0, 'ball' => [93, 54], 'team' => [[56, 48, 'GK'], [68, 22, '4'], [66, 74, '10'], [86, 24, '34'], [87, 64, '12']], 'opp' => [[90, 50, '1'], [76, 36, 'D1'], [76, 56, 'D2'], [84, 42, 'D3'], [84, 58, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.45, 'type' => 'pass', 'x1' => 48, 'y1' => 50, 'x2' => 66, 'y2' => 20],
                    ['fromT' => 0.45, 'toT' => 0.80, 'type' => 'pass', 'x1' => 66, 'y1' => 20, 'x2' => 86, 'y2' => 64],
                    ['fromT' => 0.80, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 86, 'y1' => 64, 'x2' => 93, 'y2' => 54],
                ],
                [
                    "Setup Superioritas: Tim menerapkan {$title} dengan 5 pemain aktif di area serangan.",
                    'Sirkulasi Cepat: Bola digulirkan cepat dari sisi ke sisi untuk menggeser blok pertahanan lawan.',
                    'Eksploitasi Celah: Umpan silang menuju tiang jauh diselesaikan dengan tembakan satu sentuhan.',
                ],
            ],

            default => [
                [
                    ['t' => 0.0, 'ball' => [32, 50], 'team' => [[10, 50, 'GK'], [32, 50, '4'], [48, 24, '34'], [48, 76, '10'], [70, 50, '12']], 'opp' => [[90, 50, '1'], [48, 50, 'D1'], [58, 30, 'D2'], [58, 70, 'D3'], [74, 50, 'D4']]],
                    ['t' => 0.45, 'ball' => [54, 24], 'team' => [[10, 50, 'GK'], [44, 54, '4'], [54, 24, '34'], [62, 72, '10'], [74, 44, '12']], 'opp' => [[90, 50, '1'], [52, 44, 'D1'], [62, 28, 'D2'], [62, 66, 'D3'], [76, 48, 'D4']]],
                    ['t' => 0.82, 'ball' => [76, 68], 'team' => [[10, 50, 'GK'], [50, 54, '4'], [60, 24, '34'], [76, 68, '10'], [76, 42, '12']], 'opp' => [[90, 50, '1'], [56, 44, 'D1'], [64, 30, 'D2'], [66, 62, 'D3'], [78, 48, 'D4']]],
                    ['t' => 1.0, 'ball' => [93, 50], 'team' => [[10, 50, 'GK'], [52, 54, '4'], [62, 24, '34'], [78, 68, '10'], [78, 42, '12']], 'opp' => [[90, 50, '1'], [58, 44, 'D1'], [66, 30, 'D2'], [68, 62, 'D3'], [80, 48, 'D4']]],
                ],
                [
                    ['fromT' => 0.02, 'toT' => 0.45, 'type' => 'pass', 'x1' => 32, 'y1' => 50, 'x2' => 54, 'y2' => 24],
                    ['fromT' => 0.2, 'toT' => 0.82, 'type' => 'move', 'x1' => 48, 'y1' => 76, 'x2' => 76, 'y2' => 68],
                    ['fromT' => 0.45, 'toT' => 0.82, 'type' => 'pass', 'x1' => 54, 'y1' => 24, 'x2' => 76, 'y2' => 68],
                    ['fromT' => 0.82, 'toT' => 1.0, 'type' => 'shoot', 'x1' => 76, 'y1' => 68, 'x2' => 93, 'y2' => 50],
                ],
                [
                    "Posisi Awal: Pemain menempati struktur {$title} dengan opsi umpan segitiga.",
                    'Kombinasi & Pergerakan: Bola mengalir ke sisi flank sementara pemain lain bergerak mengisi ruang.',
                    'Penyelesaian Akhir: Umpan akhir membuka peluang tembakan bersih ke gawang lawan.',
                ],
            ],
        };
    }
}
