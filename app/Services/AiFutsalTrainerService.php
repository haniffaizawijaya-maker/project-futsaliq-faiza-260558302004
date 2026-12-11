<?php

namespace App\Services;

use App\Models\AiRecommendation;
use App\Models\AppNotification;
use App\Models\SkillAssessment;
use App\Models\User;

class AiFutsalTrainerService
{
    /**
     * Generate and store an AI recommendation from a skill assessment.
     */
    public function generateFromAssessment(User $player, SkillAssessment $assessment): AiRecommendation
    {
        $skills = [
            'Passing' => $assessment->passing,
            'Shooting' => $assessment->shooting,
            'Dribbling' => $assessment->dribbling,
            'Speed' => $assessment->speed,
            'Stamina' => $assessment->stamina,
            'Ball Control' => $assessment->ball_control,
        ];

        arsort($skills);
        $strengthKey = array_key_first($skills);
        $strengthVal = $skills[$strengthKey];

        asort($skills);
        $weaknessKey = array_key_first($skills);
        $weaknessVal = $skills[$weaknessKey];

        $position = $player->playerProfile?->position ?? 'Flank';

        $summary = "Analisis AI untuk posisi {$position} (Overall {$assessment->overall_score}/100): "
            ."Kekuatan utama berada pada {$strengthKey} ({$strengthVal}/100) yang sangat mendukung peran transisi tim. "
            ."Prioritas peningkatan berada pada {$weaknessKey} ({$weaknessVal}/100) agar performa tetap konsisten sepanjang 2x20 menit pertandingan.";

        $drills = $this->drillsForWeakness($weaknessKey, $position);
        $weeklyPlan = $this->weeklyPlanFor($weaknessKey, $strengthKey);

        $recommendation = AiRecommendation::create([
            'player_id' => $player->id,
            'skill_assessment_id' => $assessment->id,
            'strength_skill' => "{$strengthKey} ({$strengthVal}/100)",
            'weakness_skill' => "{$weaknessKey} ({$weaknessVal}/100)",
            'summary' => $summary,
            'recommended_drills' => $drills,
            'weekly_plan' => $weeklyPlan,
        ]);

        AppNotification::create([
            'user_id' => $player->id,
            'title' => 'Analisis AI Personal Trainer Selesai',
            'message' => "Fokus minggu ini: tingkatkan {$weaknessKey} dengan {$drills[0]['name']}.",
            'type' => 'ai',
            'is_read' => false,
        ]);

        return $recommendation;
    }

    /**
     * Generate an AI Coach chatbot reply tailored to the user's question and live stats.
     */
    public function replyToChat(User $user, string $prompt): string
    {
        $text = strtolower(trim($prompt));
        $assessment = $user->latestAssessment;
        $position = $user->playerProfile?->position ?? 'Flank';

        if (str_contains($text, 'kelemahan') || str_contains($text, 'analisis') || str_contains($text, 'nilai')) {
            if (! $assessment) {
                return 'Kamu belum memiliki data Skill Assessment. Silakan isi tes kemampuan di menu Skill Assessment terlebih dahulu agar AI dapat menganalisis kekuatan dan kelemahanmu secara akurat.';
            }

            $skills = [
                'Passing' => $assessment->passing,
                'Shooting' => $assessment->shooting,
                'Dribbling' => $assessment->dribbling,
                'Speed' => $assessment->speed,
                'Stamina' => $assessment->stamina,
                'Ball Control' => $assessment->ball_control,
            ];
            arsort($skills);
            $best = array_key_first($skills);
            asort($skills);
            $weak = array_key_first($skills);

            return "Berdasarkan data assessment terakhirmu (Overall {$assessment->overall_score}/100, posisi {$position}):\n"
                ."• Kekuatan terbaik: {$best} ({$skills[$best]}/100) — pertahankan sebagai senjata utama saat build-up.\n"
                ."• Area yang perlu ditingkatkan: {$weak} ({$skills[$weak]}/100).\n"
                ."• Saran latihan cepat: Lakukan 3 set drill khusus {$weak} selama 20 menit sebelum sesi game internal.";
        }

        if (str_contains($text, 'stamina') || str_contains($text, 'fisik') || str_contains($text, 'lari')) {
            return "Program Stamina Futsal (HIIT Spesifik Lapangan 20x40m):\n"
                ."1. Shuttle Run 10-20-10m: 6 repetisi, istirahat 45 detik antar set (3 set).\n"
                ."2. Interval 4v4 High Press: 4 menit intensitas penuh, 2 menit recovery aktif.\n"
                .'3. Core & Ankle Stability: Plank 3x45 detik + single-leg hop untuk mencegah cedera engkel.';
        }

        if (str_contains($text, 'shooting') || str_contains($text, 'tendang') || str_contains($text, 'gol')) {
            return "Menu Peningkatan Akurasi Shooting ({$position}):\n"
                ."1. Toe-Poke & Instep Target Drill: 20 tembakan ke sudut bawah gawang dari jarak 7-10 meter.\n"
                ."2. First-Time Finishing: Terima umpan cut-back dari flank lalu eksekusi maksimal 2 sentuhan.\n"
                .'3. Tips teknik: Kunci pergelangan kaki, condongkan badan sedikit ke depan agar bola tidak melambung.';
        }

        if (str_contains($text, 'formasi') || str_contains($text, 'taktik') || str_contains($text, '3-1') || str_contains($text, '4-0')) {
            return "Perbandingan Taktik Futsal:\n"
                ."• Formasi 3-1 (Diamond): Ideal jika tim punya Pivot kuat untuk menahan bola dan melakukan wall-pass.\n"
                ."• Formasi 4-0: Mengandalkan rotasi cepat tanpa pivot murni, sangat efektif membongkar pertahanan man-to-man yang rapat.\n"
                ."• Tips untuk {$position}: Selalu jaga jarak antar lini 5-7 meter agar sudut passing tetap terbuka.";
        }

        if (str_contains($text, 'passing') || str_contains($text, 'kontrol') || str_contains($text, 'dribbling')) {
            return "Drill Teknik Dasar Futsal (Sole Control & Passing):\n"
                ."1. Rondo 4v1 Sentuhan Maksimal 2x: Melatih visi dan kecepatan pengambilan keputusan.\n"
                ."2. Wall Pass Cepat 1-2: Gunakan telapak kaki (sole) untuk kontrol bola mati sebelum mengumpan.\n"
                .'3. Cone Slalom Sole-Roll: 5 set x 30 detik untuk kelincahan dribbling di ruang sempit.';
        }

        return "Halo {$user->name}! Sebagai AI Futsal Coach, saya siap membantumu menyusun program latihan.\n"
            ."Kamu bisa menanyakan:\n"
            ."• \"Analisis kelemahan saya\" (berdasarkan skor assessment terbarumu)\n"
            ."• \"Menu latihan stamina futsal\"\n"
            ."• \"Tips akurasi shooting\"\n"
            .'• "Perbedaan formasi 3-1 dan 4-0"';
    }

    /**
     * @return array<int, array{name: string, duration: string, focus: string, intensity: string}>
     */
    private function drillsForWeakness(string $weakness, string $position): array
    {
        return match ($weakness) {
            'Stamina' => [
                ['name' => 'HIIT Shuttle Run 20m', 'duration' => '15 Menit', 'focus' => 'VO2Max & Recovery', 'intensity' => 'Tinggi'],
                ['name' => '4v4 High-Press Transition', 'duration' => '20 Menit', 'focus' => 'Endurance Bertanding', 'intensity' => 'Tinggi'],
                ['name' => 'Repeated Sprint Ability (RSA)', 'duration' => '12 Menit', 'focus' => 'Ledakan Tenaga Berulang', 'intensity' => 'Sedang-Tinggi'],
            ],
            'Shooting' => [
                ['name' => "Cut-Back First-Time Finish ({$position})", 'duration' => '15 Menit', 'focus' => 'Akurasi Tembakan Cepat', 'intensity' => 'Sedang'],
                ['name' => 'Toe-Poke Corner Target', 'duration' => '12 Menit', 'focus' => 'Power & Penempatan Sudut', 'intensity' => 'Sedang'],
                ['name' => '1v1 Pivot Turn & Shoot', 'duration' => '18 Menit', 'focus' => 'Penyelesaian di Ruang Sempit', 'intensity' => 'Tinggi'],
            ],
            'Passing' => [
                ['name' => 'Rondo 4v2 Satu Sentuhan', 'duration' => '15 Menit', 'focus' => 'Kecepatan & Akurasi Umpan', 'intensity' => 'Sedang'],
                ['name' => 'Parallel & Diagonal Wall Pass', 'duration' => '15 Menit', 'focus' => 'Visi Bermain', 'intensity' => 'Sedang'],
                ['name' => 'Pressure Build-Up 3v2', 'duration' => '20 Menit', 'focus' => 'Umpan Terobosan', 'intensity' => 'Tinggi'],
            ],
            'Dribbling' => [
                ['name' => 'Sole-Roll Cone Slalom', 'duration' => '12 Menit', 'focus' => 'Kontrol Telapak Kaki', 'intensity' => 'Sedang'],
                ['name' => '1v1 Flank Beat-the-Defender', 'duration' => '18 Menit', 'focus' => 'Perubahan Arah Cepat', 'intensity' => 'Tinggi'],
                ['name' => 'Close-Space Ball Shielding', 'duration' => '15 Menit', 'focus' => 'Proteksi Bola', 'intensity' => 'Sedang'],
            ],
            'Speed' => [
                ['name' => 'Ladder Agility & 10m Sprint', 'duration' => '15 Menit', 'focus' => 'Akselerasi Awal', 'intensity' => 'Tinggi'],
                ['name' => 'Reactive Color-Cone Sprint', 'duration' => '12 Menit', 'focus' => 'Kecepatan Reaksi', 'intensity' => 'Tinggi'],
                ['name' => 'Counter-Attack 3v2 Sprint', 'duration' => '18 Menit', 'focus' => 'Kecepatan Transisi', 'intensity' => 'Tinggi'],
            ],
            default => [
                ['name' => 'Sole-Trap & Turn Drill', 'duration' => '15 Menit', 'focus' => 'Sentuhan Pertama', 'intensity' => 'Sedang'],
                ['name' => 'Aerial & Bounce Control', 'duration' => '12 Menit', 'focus' => 'Kontrol Bola Sulit', 'intensity' => 'Sedang'],
                ['name' => 'Tight Triangle Passing', 'duration' => '15 Menit', 'focus' => 'Ketelitian Kontrol', 'intensity' => 'Sedang'],
            ],
        };
    }

    /**
     * @return array<int, array{day: string, session: string, duration: string}>
     */
    private function weeklyPlanFor(string $weakness, string $strength): array
    {
        return [
            ['day' => 'Senin', 'session' => "Pemulihan Aktif & Teknik {$strength}", 'duration' => '45 Menit'],
            ['day' => 'Rabu', 'session' => "Fokus Intensif Peningkatan {$weakness}", 'duration' => '60 Menit'],
            ['day' => 'Jumat', 'session' => 'Simulasi Taktik 4-0 & Set Piece', 'duration' => '75 Menit'],
            ['day' => 'Minggu', 'session' => 'Match Scrimmage & Evaluasi AI', 'duration' => '60 Menit'],
        ];
    }
}
