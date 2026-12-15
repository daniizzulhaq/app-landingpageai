<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Starter catalogue of prompt packs. Sold counts start at 0: they only grow
 * when the admin approves real payments.
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $terms = [
            'id' => "• Produk digital, dikirim lewat email dan halaman order.\n• Untuk pemakaian pribadi atau satu bisnis. Dilarang dijual ulang.\n• Butuh akun AI milikmu sendiri (tidak termasuk).\n• Garansi perbaikan atau refund 7 hari kalau prompt tidak bekerja seperti dijelaskan.",
            'en' => "• Digital product, delivered by email and on the order page.\n• For personal use or one business. Resale is not allowed.\n• Requires your own AI account (not included).\n• 7-day fix-or-refund guarantee if a prompt does not work as described.",
            'zh' => "• 数字商品，通过邮件和订单页面交付。\n• 仅限个人或单一企业使用，禁止转售。\n• 需要你自己的 AI 账号（不包含在内）。\n• 如提示词效果与描述不符，7 天内可修复或退款。",
        ];

        $products = [
            [
                'slug' => 'claude-coding-pro', 'category' => 'prompt-claude', 'price' => 19, 'cover' => 'claude', 'badge' => 'bestseller', 'featured' => true,
                'variants' => [[['id' => 'Basic · 40 prompt', 'en' => 'Basic · 40 prompts', 'zh' => '基础版 · 40 条'], 19], [['id' => 'Pro · 120 prompt + system prompt', 'en' => 'Pro · 120 prompts + system prompts', 'zh' => '专业版 · 120 条 + 系统提示词'], 39]],
                't' => [
                    'id' => ['Claude Coding Pro', 'Prompt untuk review kode, refactor, dan debugging yang rapi di Claude.', "Kumpulan prompt untuk developer yang memakai Claude setiap hari: code review, menulis test, refactor bertahap, menjelaskan kode lama, dan mencari bug.\n\nSetiap prompt punya contoh input dan hasil, plus catatan kapan sebaiknya dipakai."],
                    'en' => ['Claude Coding Pro', 'Prompts for clean code review, refactoring and debugging in Claude.', "Prompts for developers who use Claude every day: code review, writing tests, step-by-step refactors, explaining legacy code and hunting bugs.\n\nEach prompt comes with an example input and result, plus notes on when to use it."],
                    'zh' => ['Claude 编程专业版', '在 Claude 中进行代码审查、重构和调试的提示词。', "为每天使用 Claude 的开发者准备：代码审查、编写测试、分步重构、解释旧代码和排查 Bug。\n\n每条提示词都附有输入与输出示例，以及适用场景说明。"],
                ],
                'faq' => [
                    'id' => [['Bahasa pemrograman apa saja?', 'Prompt-nya umum dan sudah diuji di PHP, JavaScript/TypeScript, Python, dan Go.']],
                    'en' => [['Which programming languages?', 'The prompts are language-agnostic and were tested with PHP, JavaScript/TypeScript, Python and Go.']],
                    'zh' => [['支持哪些编程语言？', '提示词与语言无关，已在 PHP、JavaScript/TypeScript、Python 和 Go 上测试。']],
                ],
            ],
            [
                'slug' => 'claude-writing-studio', 'category' => 'prompt-claude', 'price' => 15, 'cover' => 'claude',
                't' => [
                    'id' => ['Claude Writing Studio', 'Dari draf kasar ke tulisan yang enak dibaca, dengan suaramu sendiri.', "Prompt untuk menyunting, memperjelas, dan menyesuaikan gaya tulisan tanpa terdengar seperti AI. Cocok untuk artikel, newsletter, dan email penting."],
                    'en' => ['Claude Writing Studio', 'From rough draft to clear writing, in your own voice.', "Prompts for editing, clarifying and matching your writing style without sounding like AI. Good for articles, newsletters and important emails."],
                    'zh' => ['Claude 写作工作室', '从草稿到清晰好读的文字，保留你自己的风格。', "用于编辑、润色并保持个人文风的提示词，读起来不像 AI。适合文章、通讯和重要邮件。"],
                ],
            ],
            [
                'slug' => 'gemini-research-kit', 'category' => 'prompt-gemini', 'price' => 17, 'cover' => 'gemini', 'badge' => 'new',
                't' => [
                    'id' => ['Gemini Research Kit', 'Riset topik, rangkum sumber, dan susun temuan dengan Gemini.', "Alur prompt untuk riset: memetakan pertanyaan, merangkum dokumen panjang, membandingkan sumber, dan menulis ringkasan dengan kutipan."],
                    'en' => ['Gemini Research Kit', 'Research a topic, summarise sources and organise findings with Gemini.', "A prompt flow for research: map the questions, summarise long documents, compare sources and write a summary with citations."],
                    'zh' => ['Gemini 研究套件', '用 Gemini 研究主题、总结资料并整理结论。', "一套研究用提示词流程：梳理问题、总结长文档、比较资料来源，并撰写带引用的摘要。"],
                ],
            ],
            [
                'slug' => 'gemini-marketing-pack', 'category' => 'prompt-gemini', 'price' => 12, 'cover' => 'gemini',
                't' => [
                    'id' => ['Gemini Marketing Pack', 'Ide kampanye, copy iklan, dan analisis kompetitor.', "Prompt untuk tim kecil: brainstorming kampanye, menulis variasi copy iklan, dan membaca strategi kompetitor dari data publik."],
                    'en' => ['Gemini Marketing Pack', 'Campaign ideas, ad copy and competitor analysis.', "Prompts for small teams: campaign brainstorming, ad copy variations and reading competitor strategy from public data."],
                    'zh' => ['Gemini 营销包', '活动创意、广告文案与竞品分析。', "为小团队准备：活动头脑风暴、广告文案变体，以及从公开数据解读竞争对手策略。"],
                ],
            ],
            [
                'slug' => 'chatgpt-business-ops', 'category' => 'prompt-chatgpt', 'price' => 21, 'cover' => 'chatgpt', 'badge' => 'bestseller', 'featured' => true,
                'variants' => [[['id' => 'Starter · 1 pengguna', 'en' => 'Starter · 1 user', 'zh' => '入门版 · 1 人'], 21], [['id' => 'Tim · 5 pengguna', 'en' => 'Team · 5 users', 'zh' => '团队版 · 5 人'], 59]],
                't' => [
                    'id' => ['ChatGPT Business Ops', 'SOP, laporan mingguan, dan balasan pelanggan dalam hitungan menit.', "Prompt untuk operasional harian: menyusun SOP, merapikan laporan, membuat template balasan pelanggan, dan rapat yang lebih singkat."],
                    'en' => ['ChatGPT Business Ops', 'SOPs, weekly reports and customer replies in minutes.', "Prompts for daily operations: drafting SOPs, tidying reports, customer reply templates and shorter meetings."],
                    'zh' => ['ChatGPT 业务运营', '几分钟内完成 SOP、周报和客户回复。', "用于日常运营的提示词：编写 SOP、整理报告、客户回复模板，让会议更高效。"],
                ],
            ],
            [
                'slug' => 'chatgpt-content-calendar', 'category' => 'prompt-chatgpt', 'price' => 9, 'cover' => 'chatgpt',
                't' => [
                    'id' => ['ChatGPT Content Calendar', 'Kalender konten 30 hari untuk media sosial dalam satu sesi.', "Isi brief singkat tentang bisnismu, dan prompt ini menyusun kalender konten 30 hari lengkap dengan caption dan ide visual."],
                    'en' => ['ChatGPT Content Calendar', 'A 30-day social media content calendar in one session.', "Fill in a short brief about your business and these prompts build a 30-day content calendar with captions and visual ideas."],
                    'zh' => ['ChatGPT 内容日历', '一次生成 30 天社交媒体内容日历。', "填写一份简短的业务简介，即可生成包含文案和视觉创意的 30 天内容日历。"],
                ],
            ],
            [
                'slug' => 'workflow-customer-support', 'category' => 'workflow', 'price' => 29, 'cover' => 'workflow',
                't' => [
                    'id' => ['Workflow Customer Support AI', 'Alur lengkap: klasifikasi tiket, draf balasan, dan eskalasi.', "Template workflow langkah demi langkah untuk tim support: memilah tiket masuk, menyiapkan draf balasan, dan menandai kasus yang perlu manusia. Bisa dipakai dengan Claude, Gemini, atau ChatGPT."],
                    'en' => ['AI Customer Support Workflow', 'The full flow: ticket triage, reply drafts and escalation.', "A step-by-step workflow template for support teams: sort incoming tickets, prepare reply drafts and flag cases that need a human. Works with Claude, Gemini or ChatGPT."],
                    'zh' => ['AI 客服工作流', '完整流程：工单分类、回复草稿与升级处理。', "为客服团队准备的分步工作流模板：分拣工单、准备回复草稿，并标记需要人工处理的情况。适用于 Claude、Gemini 或 ChatGPT。"],
                ],
            ],
            [
                'slug' => 'workflow-research-report', 'category' => 'workflow', 'price' => 24, 'cover' => 'workflow', 'badge' => 'new',
                't' => [
                    'id' => ['Workflow Riset ke Laporan', 'Dari pertanyaan sampai laporan siap kirim, dalam 6 langkah.', "Workflow enam langkah: menyusun pertanyaan, mengumpulkan sumber, mencatat, menulis draf, memeriksa fakta, dan memoles laporan."],
                    'en' => ['Research-to-Report Workflow', 'From question to a report ready to send, in 6 steps.', "A six-step workflow: frame the question, gather sources, take notes, draft, fact-check and polish the report."],
                    'zh' => ['从研究到报告工作流', '6 步完成从问题到可发送的报告。', "六步工作流：提出问题、收集资料、做笔记、撰写草稿、核实事实、润色报告。"],
                ],
            ],
            [
                'slug' => 'all-in-one-bundle', 'category' => 'bundle', 'price' => 79, 'cover' => 'bundle', 'featured' => true,
                't' => [
                    'id' => ['Bundle All-in-One', 'Semua paket prompt dan workflow, hemat lebih dari 40%.', "Berisi semua paket di toko ini, termasuk update gratis untuk paket baru selama 12 bulan."],
                    'en' => ['All-in-One Bundle', 'Every prompt pack and workflow, over 40% off.', "Includes every pack in the store, plus free updates for new packs for 12 months."],
                    'zh' => ['全能合集', '全部提示词套装和工作流，节省 40% 以上。', "包含本店所有套装，并在 12 个月内免费获得新套装更新。"],
                ],
            ],
            [
                'slug' => 'starter-bundle', 'category' => 'bundle', 'price' => 35, 'cover' => 'bundle', 'stock' => 50,
                't' => [
                    'id' => ['Bundle Pemula', 'Tiga paket favorit untuk mulai serius pakai AI.', "Claude Writing Studio, Gemini Research Kit, dan ChatGPT Content Calendar dalam satu paket. Stok terbatas."],
                    'en' => ['Starter Bundle', 'Three favourite packs to get serious about AI.', "Claude Writing Studio, Gemini Research Kit and ChatGPT Content Calendar in one bundle. Limited stock."],
                    'zh' => ['入门合集', '三款热门套装，认真开始使用 AI。', "包含 Claude 写作工作室、Gemini 研究套件和 ChatGPT 内容日历。库存有限。"],
                ],
            ],
        ];

        $categories = Category::query()->pluck('id', 'slug');

        foreach ($products as $i => $p) {
            $product = Product::query()->updateOrCreate(['slug' => $p['slug']], [
                'category_id' => $categories[$p['category']] ?? null,
                'price_usd' => $p['price'],
                'stock' => $p['stock'] ?? null,
                'badge' => $p['badge'] ?? null,
                'cover_style' => $p['cover'],
                'is_featured' => $p['featured'] ?? false,
                'is_active' => true,
                'sort_order' => $i,
            ]);

            foreach ($p['t'] as $locale => [$name, $short, $description]) {
                $product->translations()->updateOrCreate(['locale' => $locale], [
                    'name' => $name,
                    'short_description' => $short,
                    'description' => $description,
                    'terms' => $terms[$locale],
                    'faq' => collect($p['faq'][$locale] ?? [])->map(fn ($f) => ['q' => $f[0], 'a' => $f[1]])->all(),
                ]);
            }

            $product->variants()->delete();
            foreach ($p['variants'] ?? [] as $v => [$name, $price]) {
                $product->variants()->create(['name' => $name, 'price_usd' => $price, 'sort_order' => $v]);
            }
        }
    }
}
