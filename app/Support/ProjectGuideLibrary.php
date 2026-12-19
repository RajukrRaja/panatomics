<?php

namespace App\Support;

use Illuminate\Support\Str;

final class ProjectGuideLibrary
{
    public static function topics(): array
    {
        $topics = [];
        $catalog = config('patrozen-seo.services', []);
        foreach (config('patrozen-project-guides.topics', []) as $key => $topic) {
            if (isset($catalog[$key])) {
                $topics[$key] = array_merge($topic, ['title' => $catalog[$key]['title'], 'group' => $catalog[$key]['group']]);
            }
        }
        return $topics;
    }

    public static function contexts(): array
    {
        return config('patrozen-project-guides.contexts', []);
    }

    public static function artifacts(): array
    {
        return config('patrozen-project-guides.artifacts', []);
    }

    public static function count(): int
    {
        return count(self::topics()) * count(self::contexts()) * count(self::artifacts());
    }

    public static function resolve(string $topicKey, string $contextKey, string $artifactKey): ?array
    {
        $topic = self::topics()[$topicKey] ?? null;
        $context = self::contexts()[$contextKey] ?? null;
        $artifact = self::artifacts()[$artifactKey] ?? null;
        if (!$topic || !$context || !$artifact) {
            return null;
        }

        $key = implode('/', [$topicKey, $contextKey, $artifactKey]);
        $edited = config('patrozen-project-guides.published', [])[$key] ?? [];
        $title = $topic['title'].' for '.$context['title'].': '.$artifact['title'];
        $description = $artifact['purpose'].' Plan '.$topic['focus'].' for '.Str::lower($context['title']).', including inputs and acceptance checks.';

        return [
            'key' => $key, 'title' => $title, 'description' => $description,
            'topic' => $topic, 'context' => $context, 'artifact' => $artifact,
            'url' => route('project-guides.show', [$topicKey, $contextKey, $artifactKey]),
            'indexable' => count($edited) >= 2,
            'editorial' => $edited,
            'checks' => array_merge($artifact['steps'], [
                'Review the required inputs: '.$context['inputs'].'.',
                'Confirm with the '.$context['owner'].' who will own the result.',
                'Agree whether these work products are needed: '.$topic['deliverables'].'.',
                $topic['tests'],
                'Check the business acceptance question: '.$context['check'],
                'Document evidence of '.$topic['evidence'].', or mark the outstanding gap.',
            ]),
        ];
    }

    public static function publishedLinks(): array
    {
        $links = [];
        foreach (array_keys(config('patrozen-project-guides.published', [])) as $key) {
            $parts = explode('/', $key);
            if (count($parts) !== 3) {
                continue;
            }
            $page = self::resolve(...$parts);
            if ($page && $page['indexable']) {
                $links[] = ['title' => $page['title'], 'url' => $page['url']];
            }
        }
        return $links;
    }

    public static function inventory(int $page, int $perPage = 100): array
    {
        $topics = self::topics();
        $contexts = self::contexts();
        $artifacts = self::artifacts();
        $start = ($page - 1) * $perPage;
        $end = $start + $perPage;
        $i = 0;
        $links = [];
        foreach ($topics as $topicKey => $topic) {
            foreach ($contexts as $contextKey => $context) {
                foreach ($artifacts as $artifactKey => $artifact) {
                    if ($i >= $end) {
                        return $links;
                    }
                    if ($i >= $start) {
                        $links[] = [
                            'title' => $topic['title'].' for '.$context['title'].': '.$artifact['title'],
                            'url' => route('project-guides.show', [$topicKey, $contextKey, $artifactKey]),
                        ];
                    }
                    $i++;
                }
            }
        }
        return $links;
    }
}
