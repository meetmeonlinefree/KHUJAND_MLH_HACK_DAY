<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SearchQuery extends Model
{
    use HasFactory;

    protected $table = 'search_queries';

    protected $fillable = [
        'user_query',
        'child_age',
        'gemini_response_json',
    ];

    /**
     * Decode the stored Gemini JSON response safely.
     */
    public function decodedResponse(): array
    {
        $decoded = json_decode($this->gemini_response_json ?? '', true);

        if (!is_array($decoded)) {
            return [
                'detected_language' => 'ru',
                'summary' => '',
                'voice_summary' => '',
                'recommended_activities' => [],
                'weekly_plan' => [],
                'safety_questions' => [],
                'preparation_checklist' => [],
            ];
        }

        $summary = (string) ($decoded['summary'] ?? '');

        return [
            'detected_language' => (string) ($decoded['detected_language'] ?? 'ru'),
            'summary' => $summary,
            'voice_summary' => (string) ($decoded['voice_summary'] ?? $summary),
            'recommended_activities' => is_array($decoded['recommended_activities'] ?? null)
                ? $decoded['recommended_activities']
                : [],
            'weekly_plan' => is_array($decoded['weekly_plan'] ?? null)
                ? $decoded['weekly_plan']
                : [],
            'safety_questions' => is_array($decoded['safety_questions'] ?? null)
                ? $decoded['safety_questions']
                : [],
            'preparation_checklist' => is_array($decoded['preparation_checklist'] ?? null)
                ? $decoded['preparation_checklist']
                : [],
        ];
    }

    /**
     * Compact history item representation for the sidebar/history list.
     */
    public function toHistorySummary(): array
    {
        $decoded = $this->decodedResponse();

        return [
            'id' => $this->id,
            'user_query' => $this->user_query,
            'child_age' => $this->child_age,
            'summary_preview' => Str::limit((string) ($decoded['summary'] ?? ''), 120),
            'activities_count' => count($decoded['recommended_activities'] ?? []),
            'created_at_formatted' => $this->created_at?->format('d.m.Y H:i') ?? '',
            'created_at_iso' => $this->created_at?->toIso8601String(),
        ];
    }

    /**
     * Full payload for rendering search results in the UI.
     */
    public function toFrontendPayload(): array
    {
        return [
            'id' => $this->id,
            'user_query' => $this->user_query,
            'child_age' => $this->child_age,
            'created_at_formatted' => $this->created_at?->format('d.m.Y H:i') ?? '',
            'plan' => $this->decodedResponse(),
        ];
    }
}
