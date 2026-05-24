<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Http;

class ChatbotService
{
    public function reply(string $message): string
    {
        $apiKey = config('services.openai.key');

        if ($apiKey) {
            $aiReply = $this->replyWithOpenAI($message, $apiKey);

            if ($aiReply) {
                return $aiReply;
            }
        }

        return $this->ruleBasedReply($message);
    }

    private function replyWithOpenAI(string $message, string $apiKey): ?string
    {
        $productContext = Product::query()
            ->where('is_active', true)
            ->with('brand')
            ->latest()
            ->take(12)
            ->get(['name', 'price', 'sale_price', 'type', 'stock' , 'brand_id'])
            ->map(function (Product $product) {
                $brandName = $product->brand->name ?? 'Khong ro thuong hieu';
                return sprintf(
                    '%s (%s) - %s VND - ton kho: %d',
                    $product->name,
                    $brandName,
                    $product->type === 'combo' ? 'combo' : 'san pham',
                    number_format($product->effective_price),
                    $product->stock
                );
            })
            ->implode("\n");

        $systemPrompt = "Ban la tro ly ban sua cho website SellMilk. "
            . "Tra loi ngan gon, lich su, tieng Viet, tap trung tu van mua sua va combo. "
            . "Neu khong chac chan, moi khach lien he tu van vien truc tiep.\n"
            . "Danh sach san pham hien co:\n" . $productContext;

        $response = Http::withToken($apiKey)
            ->timeout(20)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
                'max_tokens' => 220,
            ]);

        if (!$response->successful()) {
            return null;
        }

        return data_get($response->json(), 'choices.0.message.content');
    }

    private function ruleBasedReply(string $message): string
    {
        $text = mb_strtolower($message);

        if (str_contains($text, 'combo')) {
            return 'Ben minh co nhieu combo sua tiet kiem 10-20%. Ban vao muc Combo de xem chi tiet va them vao gio.';
        }

        if (str_contains($text, 'tre') || str_contains($text, 'em be')) {
            return 'Voi tre em, ban nen uu tien sua dung do tuoi va nhu cau dinh duong. Ban co the de lai do tuoi de minh goi y ky hon.';
        }

        if (str_contains($text, 'gia') || str_contains($text, 'khuyen mai')) {
            return 'Gia da hien thi tren tung san pham. Muc co sale se hien gia uu dai. Ban muon minh loc theo tam gia nao?';
        }

        if (str_contains($text, 'ship') || str_contains($text, 'giao hang')) {
            return 'Don hang duoc xu ly sau khi thanh toan/COD xac nhan. Ban nho dien dung dia chi va so dien thoai khi checkout.';
        }

        return 'Minh co the tu van sua theo do tuoi, muc tieu tang can, hoac goi y combo tiet kiem. Ban cho minh biet nhu cau cu the nhe.';
    }
}
