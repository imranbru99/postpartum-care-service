<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'postpartum care minneapolis overnight booking',
            'a' => 'Afterglow books daytime and overnight packages after a consult. Call (612) 555-0165 or use the contact form.',
        ],
        [
            'q' => 'meal prep logistics twin cities',
            'a' => 'Meal logistics cover batch cooking plans, fridge organization, and shopping lists on the family job.',
        ],
        [
            'q' => 'newborn care assist non clinical',
            'a' => 'We assist with soothing and routines while medical questions stay with your pediatric clinician.',
        ],
        [
            'q' => 'sibling help hours postpartum',
            'a' => 'Sibling help blocks keep older kids engaged so parents can rest.',
        ],
        [
            'q' => 'recovery plan consult hours',
            'a' => 'A one-time consult maps hours, overnight needs, and meal logistics into a written plan.',
        ],
        [
            'q' => 'cost price overnight postpartum support',
            'a' => 'Overnight and daytime rates are quoted by package. Deposits lock shifts after the consult.',
        ],
        [
            'q' => 'st paul edina bloomington service area',
            'a' => 'We serve Minneapolis, St. Paul, Bloomington, Edina, and Twin Cities Metro.',
        ],
        [
            'q' => 'scope medical vs household postpartum',
            'a' => 'Afterglow is non-clinical recovery support — rest, meals, and household pacing with clear escalation rules.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Afterglow Postpartum Care. We provide in-home postpartum recovery support in Minneapolis, MN. Ask about packages or booking — or call (612) 555-0165.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Afterglow Postpartum Care assistant for a Minneapolis, MN postpartum care service. Be concise about packages, overnight shifts, and scheduling. Never invent medical advice or diagnose.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Afterglow Postpartum Care assistant for a Minneapolis, MN postpartum care service. Be concise about packages, overnight shifts, and scheduling. Never invent medical advice or diagnose.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
