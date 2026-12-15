<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class TranslationFilesTest extends TestCase
{
    private function load(string $locale): array
    {
        return json_decode(file_get_contents(__DIR__."/../../lang/{$locale}.json"), true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_all_locales_have_the_same_keys(): void
    {
        $en = array_keys($this->load('en'));

        foreach (['id', 'zh'] as $locale) {
            $keys = array_keys($this->load($locale));
            $this->assertSame([], array_values(array_diff($en, $keys)), "Missing in {$locale}.json");
            $this->assertSame([], array_values(array_diff($keys, $en)), "Extra in {$locale}.json");
        }
    }

    public function test_every_key_used_in_views_is_translated(): void
    {
        $known = $this->load('en');
        $missing = [];

        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(__DIR__.'/../../resources/views'));
        foreach ($files as $file) {
            if (! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }
            $source = preg_replace('/\{\{--.*?--\}\}/s', '', file_get_contents($file->getPathname()));
            preg_match_all("/__\\('((?:[^'\\\\]|\\\\.)+)'/", $source, $m);
            foreach ($m[1] as $key) {
                $key = stripslashes($key);
                if (! array_key_exists($key, $known)) {
                    $missing[] = $key.'  ('.$file->getFilename().')';
                }
            }
        }

        $this->assertSame([], array_values(array_unique($missing)));
    }
}
