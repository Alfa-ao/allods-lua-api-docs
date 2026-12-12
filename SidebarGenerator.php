<?php

class SidebarGenerator
{
    private string $rootDir;
    private array $config;
    private array $ignoreRules = [];

    public function __construct(string $rootDir = 'docs', array $config = [])
    {
        $this->rootDir = rtrim(str_replace('\\', '/', $rootDir), '/');
        $this->config = $config;

        // без префикса корня, без лишних слешей
        foreach ($config['ignore'] ?? [] as $rule) {
            $rule = $this->relativePath((string) $rule);
            if ($rule !== '') {
                $this->ignoreRules[] = $rule;
            }
        }
    }

    public function generate(): array
    {
        $dirIterator = new RecursiveDirectoryIterator(
            $this->rootDir,
            FilesystemIterator::SKIP_DOTS | FilesystemIterator::UNIX_PATHS
        );

        $filterIterator = new RecursiveCallbackFilterIterator(
            $dirIterator,
            function ($current, $key, $iterator) {
                $relativePath = $this->relativePath($current->getPathname());

                // Отказ для папки отсекает и всю вложенность
                if ($this->isIgnored($relativePath, $current->getFilename())) {
                    return false;
                }

                // Дальше только папки и md-файлы
                return $current->isDir() || strtolower($current->getExtension()) === 'md';
            }
        );

        $iterator = new RecursiveIteratorIterator($filterIterator, RecursiveIteratorIterator::SELF_FIRST);

        $tree = [];
        $stack = [];
        $stack[0] = &$tree;

        foreach ($iterator as $file) {
            $depth = $iterator->getDepth();
            $relativePath = $this->relativePath($file->getPathname());

            $context = &$stack[$depth];

            if ($file->isDir()) {
                $item = ['text' => $this->resolveText($file->getFilename())];

                if ($depth !== 0) {
                    $item['collapsed'] = true;
                }
                $item['items'] = [];

                // Ссылка на index.md внутри папки
                if (file_exists($file->getPathname() . '/index.md')) {
                    $item['link'] = $this->normalizeLink($relativePath . '/index');
                }

                // Переопределение заголовка и ссылки
                foreach ($this->config['defaultPage'] ?? [] as $configPath => $pageData) {
                    if ($this->relativePath((string) $configPath) !== $relativePath) {
                        continue;
                    }
                    if (isset($pageData['text'])) {
                        $item['text'] = $pageData['text'];
                    }
                    if (isset($pageData['link'])) {
                        $item['link'] = $this->normalizeLink($pageData['link']);
                    }
                    break;
                }

                $context[] = $item;
                $lastIndex = count($context) - 1;
                $stack[$depth + 1] = &$context[$lastIndex]['items'];
            } else {
                $parts = explode('.', $file->getBasename('.md'));

                $context[] = [
                    'text' => $this->resolveText(end($parts)),
                    'link' => $this->normalizeLink(preg_replace('/\.md$/', '', $relativePath)),
                ];
            }

            // Разрыв ссылки перед следующей итерацией
            unset($context);
        }

        return $tree;
    }

    private function relativePath(string $path): string
    {
        $path = trim(preg_replace('#/+#', '/', str_replace('\\', '/', $path)), '/');
        $root = trim(preg_replace('#/+#', '/', str_replace('\\', '/', $this->rootDir)), '/');

        // Срезание префикса корня: docs/api/types -> api/types
        if ($root !== '' && str_starts_with($path, $root . '/')) {
            $path = substr($path, strlen($root) + 1);
        }

        return $path;
    }

    private function isIgnored(string $relativePath, string $name): bool
    {
        foreach ($this->ignoreRules as $rule) {
            // Маски вида guides/*/segments
            if (str_contains($rule, '*')) {
                if (fnmatch($rule, $relativePath) || fnmatch($rule, $name)) {
                    return true;
                }
                continue;
            }

            // Правило без слеша - имя папки или файла на любом уровне
            if (!str_contains($rule, '/')) {
                if ($name === $rule) {
                    return true;
                }
                continue;
            }

            // Точный путь плюс всё, что лежит внутри
            if ($relativePath === $rule || str_starts_with($relativePath, $rule . '/')) {
                return true;
            }
        }

        return false;
    }

    private function resolveText(string $text): string
    {
        return $this->config['rename']['text'][$text] ?? ucfirst($text);
    }

    private function normalizeLink(string $path): string
    {
        $path = str_replace('\\', '/', ltrim($path, '/\\'));
        return preg_replace('#/+#', '/', '/' . $path);
    }

    public function saveAsTsConfig(string $filePath): void
    {
        $json = json_encode(
            $this->generate(),
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );

        $tsObject = strtr($json, [
            '"text"' => 'text',
            '"collapsed"' => 'collapsed',
            '"items"' => 'items',
            '"link"' => 'link',
        ]);

        file_put_contents($filePath, "export default " . $tsObject . ";\n");
    }
}



$generator = new SidebarGenerator('docs', [
    'ignore' => [
        '.vitepress',
        'changelog',
        'public',
        'index.md',
        'search.md',
        'guides/ResourceSystem/segments'
    ],
    'rename' => [
        'text' => [
            'api' => 'API Справочник',
            'articles' => 'Иные Pages',
            'events' => 'События (Events)', 
            'constants' => 'Константы (Consts)', 
            'enums' => 'Перечисления (Enums)',
            'guides' => 'Руководство/Гайды',
            'functions' => 'Функции'
        ]
    ],
    'defaultPage' => [
        '/docs/api/types' => [ 'text' => 'LuaApiTypes', 'link' => '/api/types/LuaApi.md' ]
    ],
]);


// $sidebarArray = $generator->generate();
// print_r($sidebarArray);

$generator->saveAsTsConfig('sidebar.config.ts');

echo "Генерация завершена.";