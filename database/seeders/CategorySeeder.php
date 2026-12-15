<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'prompt-claude', 'icon' => 'sparkles', 't' => [
                'id' => ['Prompt Claude', 'Prompt untuk coding, menulis, dan analisis di Claude'],
                'en' => ['Claude Prompts', 'Prompts for coding, writing and analysis in Claude'],
                'zh' => ['Claude 提示词', '适用于 Claude 的编程、写作与分析提示词'],
            ]],
            ['slug' => 'prompt-gemini', 'icon' => 'gem', 't' => [
                'id' => ['Prompt Gemini', 'Riset, ringkasan, dan marketing dengan Gemini'],
                'en' => ['Gemini Prompts', 'Research, summaries and marketing with Gemini'],
                'zh' => ['Gemini 提示词', '用 Gemini 做研究、摘要和营销'],
            ]],
            ['slug' => 'prompt-chatgpt', 'icon' => 'message-square', 't' => [
                'id' => ['Prompt ChatGPT', 'Operasional bisnis dan konten dengan ChatGPT'],
                'en' => ['ChatGPT Prompts', 'Business operations and content with ChatGPT'],
                'zh' => ['ChatGPT 提示词', '用 ChatGPT 处理业务运营与内容'],
            ]],
            ['slug' => 'workflow', 'icon' => 'workflow', 't' => [
                'id' => ['Template Workflow', 'Alur kerja AI langkah demi langkah, siap pakai'],
                'en' => ['Workflow Templates', 'Step-by-step AI workflows, ready to use'],
                'zh' => ['工作流模板', '可直接使用的分步 AI 工作流'],
            ]],
            ['slug' => 'bundle', 'icon' => 'layers', 't' => [
                'id' => ['Bundle Hemat', 'Beberapa paket sekaligus dengan harga lebih murah'],
                'en' => ['Bundles', 'Several packs together for less'],
                'zh' => ['超值合集', '多个套装组合，更优惠'],
            ]],
        ];

        foreach ($categories as $i => $data) {
            $category = Category::query()->updateOrCreate(
                ['slug' => $data['slug']],
                ['icon' => $data['icon'], 'sort_order' => $i, 'is_active' => true],
            );

            foreach ($data['t'] as $locale => [$name, $description]) {
                $category->translations()->updateOrCreate(['locale' => $locale], ['name' => $name, 'description' => $description]);
            }
        }
    }
}
