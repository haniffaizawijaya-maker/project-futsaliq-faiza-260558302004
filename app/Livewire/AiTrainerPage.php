<?php

namespace App\Livewire;

use App\Models\AiConversation;
use App\Models\MatchRecord;
use App\Models\TrainingProgram;
use App\Models\TrainingSchedule;
use App\Services\AiFutsalTrainerService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('AI Personal Trainer & Assistant – FUTSALIQ')]
class AiTrainerPage extends Component
{
    public string $messageInput = '';

    public function sendMessage(AiFutsalTrainerService $aiService, ?string $quickPrompt = null): void
    {
        $text = trim($quickPrompt ?? $this->messageInput);

        if ($text === '') {
            return;
        }

        $user = Auth::user()->load(['latestAssessment', 'playerProfile']);

        AiConversation::create([
            'user_id' => $user->id,
            'role' => 'user',
            'message' => $text,
        ]);

        $reply = $aiService->replyToChat($user, $text);

        AiConversation::create([
            'user_id' => $user->id,
            'role' => 'assistant',
            'message' => $reply,
        ]);

        $this->messageInput = '';
    }

    public function regenerateAnalysis(AiFutsalTrainerService $aiService): void
    {
        $user = Auth::user()->load(['latestAssessment', 'playerProfile']);
        if (! $user->latestAssessment) {
            session()->flash('status', 'Isi Skill Assessment terlebih dahulu agar AI dapat membuat laporan.');

            return;
        }

        $aiService->generateFromAssessment($user, $user->latestAssessment);
        session()->flash('status', 'Laporan AI Personal Trainer berhasil diperbarui!');
    }

    public function render()
    {
        $user = Auth::user()->load(['latestAiRecommendation', 'latestAssessment']);

        $messages = $user->aiConversations()
            ->orderBy('id')
            ->take(30)
            ->get();

        $nextSchedule = TrainingSchedule::where('status', 'upcoming')->orderBy('scheduled_at')->first();
        $lastMatch = MatchRecord::orderByDesc('match_date')->first();
        $totalMinutes = TrainingProgram::sum('duration_minutes') + 1850;
        $totalSessions = TrainingSchedule::count() + 40;
        $avgDuration = $totalSessions > 0 ? (int) round($totalMinutes / $totalSessions) : 65;

        $phases = [
            ['label' => 'Tactics', 'minutes' => 839, 'pct' => 25, 'color' => '#22C55E'],
            ['label' => 'Technique', 'minutes' => 772, 'pct' => 23, 'color' => '#F59E0B'],
            ['label' => 'Physical', 'minutes' => 719, 'pct' => 22, 'color' => '#38BDF8'],
            ['label' => 'Scrimmage', 'minutes' => 610, 'pct' => 18, 'color' => '#F43F5E'],
            ['label' => 'Warm-up', 'minutes' => 404, 'pct' => 12, 'color' => '#A855F7'],
        ];

        return view('livewire.ai-trainer-page', [
            'user' => $user,
            'recommendation' => $user->latestAiRecommendation,
            'messages' => $messages,
            'nextSchedule' => $nextSchedule,
            'lastMatch' => $lastMatch,
            'totalSessions' => $totalSessions,
            'totalMinutes' => $totalMinutes,
            'avgDuration' => $avgDuration,
            'phases' => $phases,
        ])->layoutData(['header' => 'Training Reports & AI Assistant']);
    }
}
