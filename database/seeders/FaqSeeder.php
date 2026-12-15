<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        if (Faq::query()->exists()) {
            return;
        }

        $faqs = [
            [
                'id' => ['Apa yang saya dapat setelah membeli?', 'File berisi prompt (PDF + teks siap salin) dan panduan pemakaian. Link unduhan dikirim ke email dan muncul di halaman order setelah pembayaran diverifikasi.'],
                'en' => ['What do I get after buying?', 'A file with the prompts (PDF + copy-ready text) and a usage guide. The download link is emailed to you and shown on your order page once payment is verified.'],
                'zh' => ['购买后会收到什么？', '包含提示词的文件（PDF + 可直接复制的文本）和使用指南。付款审核通过后，下载链接会发送到你的邮箱，并显示在订单页面。'],
            ],
            [
                'id' => ['Apakah ini akun Claude, Gemini, atau ChatGPT?', 'Bukan. Kami menjual prompt dan template, bukan akun. Kamu memakai akunmu sendiri (gratis atau berbayar) dari penyedia resminya.'],
                'en' => ['Is this a Claude, Gemini or ChatGPT account?', 'No. We sell prompts and templates, not accounts. You use your own account (free or paid) from the official provider.'],
                'zh' => ['这是 Claude、Gemini 或 ChatGPT 账号吗？', '不是。我们出售的是提示词和模板，不是账号。你需要使用自己在官方平台注册的账号（免费或付费均可）。'],
            ],
            [
                'id' => ['Bagaimana cara bayar dengan crypto?', 'Pilih USDT (TRC20), TRX, atau BTC saat checkout. Kirim jumlah yang tertera persis (termasuk digit terakhirnya) ke alamat yang ditampilkan dalam 60 menit, lalu upload screenshot dan TXID.'],
                'en' => ['How do I pay with crypto?', 'Choose USDT (TRC20), TRX or BTC at checkout. Send the exact amount shown (including the last digits) to the address shown within 60 minutes, then upload a screenshot and the TXID.'],
                'zh' => ['如何用加密货币付款？', '结账时选择 USDT（TRC20）、TRX 或 BTC。在 60 分钟内向页面显示的地址转入准确金额（包括最后几位小数），然后上传截图和交易哈希（TXID）。'],
            ],
            [
                'id' => ['Berapa lama verifikasinya?', 'Biasanya 5–30 menit di jam operasional. Pembayaran di luar jam operasional diverifikasi keesokan paginya.'],
                'en' => ['How long does verification take?', 'Usually 5–30 minutes during operating hours. Payments outside those hours are verified the next morning.'],
                'zh' => ['审核需要多长时间？', '营业时间内通常为 5–30 分钟。非营业时间的付款将在次日上午审核。'],
            ],
            [
                'id' => ['Bagaimana kalau saya salah kirim jaringan?', 'Transfer lewat jaringan yang salah tidak bisa ditarik kembali, oleh kami maupun oleh siapa pun. Selalu cek badge jaringan di halaman pembayaran sebelum mengirim.'],
                'en' => ['What if I send on the wrong network?', 'A transfer on the wrong network cannot be recovered, by us or anyone else. Always check the network badge on the payment page before sending.'],
                'zh' => ['如果转错了网络怎么办？', '通过错误网络的转账无法找回，我们和任何人都无能为力。转账前请务必核对付款页面上的网络标识。'],
            ],
            [
                'id' => ['Bisa refund?', 'Kalau prompt tidak bekerja seperti yang dijelaskan, kami perbaiki atau refund dalam 7 hari. Hubungi kami dengan kode order dan contoh hasilnya.'],
                'en' => ['Can I get a refund?', 'If a prompt does not work as described, we fix it or refund you within 7 days. Contact us with your order code and an example of the result.'],
                'zh' => ['可以退款吗？', '如果提示词效果与描述不符，我们会在 7 天内修复或退款。请附上订单号和输出示例联系我们。'],
            ],
        ];

        foreach ($faqs as $i => $translations) {
            $faq = Faq::query()->create(['sort_order' => $i, 'is_active' => true]);
            foreach ($translations as $locale => [$question, $answer]) {
                $faq->translations()->create(compact('locale', 'question', 'answer'));
            }
        }
    }
}
