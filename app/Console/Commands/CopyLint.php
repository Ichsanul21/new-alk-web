<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Category;
use App\Models\CoreValue;
use App\Models\Mission;
use App\Models\Pillar;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CopyLint extends Command
{
    protected $signature = 'copy:lint {--strict : Treat meta length warnings as errors}';

    protected $description = 'Check em dashes, banned terms, translations, and meta lengths';

    private array $errors = [];

    private array $warnings = [];

    private array $banned = [
        'solusi terbaik',
        'terdepan',
        'revolusioner',
        'tercanggih',
        'one-stop',
        'di era digital',
        'tanpa batas',
        'mengubah segalanya',
        'sinergi',
        'kelas dunia',
        'cutting-edge',
        'seamless',
        'revolutionary',
        'next-generation',
        'ai-powered',
        'game-changer',
        'unlock',
        'empower',
        'leverage',
        'ultimate',
        'world-class',
        'best-in-class',
        'transformative',
        'effortless',
    ];

    public function handle(): int
    {
        $this->scanLanguageFiles();
        $this->scanDatabase();

        foreach ($this->errors as $error) {
            $this->line('<fg=red>ERROR</> '.$error);
        }

        foreach ($this->warnings as $warning) {
            $this->line('<fg=yellow>WARN</> '.$warning);
        }

        $errorCount = count($this->errors);
        $warningCount = count($this->warnings);

        if ($errorCount === 0 && $warningCount === 0) {
            $this->info('Copy lint passed.');

            return self::SUCCESS;
        }

        $this->newLine();
        $this->line("Copy lint found {$errorCount} error(s) and {$warningCount} warning(s).");

        if ($errorCount > 0 || ($this->option('strict') && $warningCount > 0)) {
            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function scanLanguageFiles(): void
    {
        foreach (File::allFiles(lang_path()) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $data = require $file->getPathname();
            $relative = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname());

            $this->scanValue($data, $relative);
        }
    }

    private function scanDatabase(): void
    {
        try {
            if ($settings = SiteSetting::query()->first()) {
                $this->scanValue($settings->getAttributes(), 'site_settings');

                foreach (['id', 'en'] as $locale) {
                    $this->checkMetaLengths(
                        'site_settings.meta_title.'.$locale,
                        $settings->t('meta_title', $locale),
                        50,
                        60,
                    );
                    $this->checkMetaLengths(
                        'site_settings.meta_description.'.$locale,
                        $settings->t('meta_description', $locale),
                        140,
                        160,
                    );
                }
            }

            foreach (Service::query()->get() as $service) {
                $this->scanModel($service, ['title', 'lead', 'body', 'bullets', 'best_for'], 'service #'.$service->id, true);
            }

            foreach (Pillar::query()->get() as $pillar) {
                $this->scanModel($pillar, ['title', 'lead', 'body'], 'pillar #'.$pillar->id, true);
            }

            foreach (CoreValue::query()->get() as $value) {
                $this->scanModel($value, ['label', 'definition'], 'core value #'.$value->id, true);
            }

            foreach (Mission::query()->get() as $mission) {
                $this->scanModel($mission, ['body'], 'mission #'.$mission->id, true);
            }

            foreach (Category::query()->get() as $category) {
                $this->scanModel($category, ['name', 'description'], 'category #'.$category->id, true);
            }

            foreach (Article::query()->get() as $article) {
                $this->scanModel(
                    $article,
                    ['title', 'excerpt', 'body'],
                    'article #'.$article->id,
                    $article->published_at !== null && $article->published_at->isPast(),
                );

                foreach (['id', 'en'] as $locale) {
                    $this->checkMetaLengths('article #'.$article->id.' meta_title '.$locale, $article->t('meta_title', $locale), 50, 60);
                    $this->checkMetaLengths('article #'.$article->id.' meta_description '.$locale, $article->t('meta_description', $locale), 140, 160);
                }
            }

            foreach (Project::query()->get() as $project) {
                $this->scanModel(
                    $project,
                    ['title', 'summary', 'body'],
                    'project #'.$project->id,
                    $project->published_at !== null && $project->published_at->isPast(),
                );

                foreach (['id', 'en'] as $locale) {
                    $this->checkMetaLengths('project #'.$project->id.' meta_title '.$locale, $project->t('meta_title', $locale), 50, 60);
                    $this->checkMetaLengths('project #'.$project->id.' meta_description '.$locale, $project->t('meta_description', $locale), 140, 160);
                }
            }
        } catch (\Throwable $exception) {
            $this->warnings[] = 'Database scan skipped: '.$exception->getMessage();
        }
    }

    private function scanModel($model, array $fields, string $label, bool $requireBoth): void
    {
        foreach ($fields as $field) {
            $raw = $model->getAttribute($field);
            $this->scanValue($raw, $label.' '.$field);

            if (! $requireBoth || ! is_array($raw)) {
                continue;
            }

            foreach (['id', 'en'] as $locale) {
                $value = $raw[$locale] ?? null;

                if (is_array($value)) {
                    $empty = count(array_filter($value, fn ($item) => is_string($item) ? trim($item) !== '' : $item !== null)) === 0;
                } else {
                    $empty = $value === null || trim((string) $value) === '';
                }

                if ($empty) {
                    $this->errors[] = $label.' '.$field.' is missing the '.$locale.' translation';
                }
            }
        }
    }

    private function scanValue(mixed $value, string $path): void
    {
        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $this->scanValue($item, $path.'.'.$key);
            }

            return;
        }

        if (! is_string($value) || trim($value) === '') {
            return;
        }

        if (str_contains($value, "\u{2014}")) {
            $this->errors[] = $path.' contains an em dash';
        }

        $lower = Str::lower($value);

        foreach ($this->banned as $term) {
            if (Str::contains($lower, $term)) {
                $this->errors[] = $path.' uses banned term "'.$term.'"';
            }
        }
    }

    private function checkMetaLengths(string $label, ?string $value, int $min, int $max): void
    {
        if ($value === null || trim($value) === '') {
            return;
        }

        $length = Str::length(trim($value));

        if ($length < $min || $length > $max) {
            $this->warnings[] = $label.' is '.$length.' characters, target '.$min.' to '.$max;
        }
    }
}
