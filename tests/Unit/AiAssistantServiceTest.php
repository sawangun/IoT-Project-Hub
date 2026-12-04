<?php

namespace Tests\Unit;

use App\Services\AiAssistantService;
use PHPUnit\Framework\TestCase;

class AiAssistantServiceTest extends TestCase
{
    public function test_parse_reply_extracts_tagged_recommendations(): void
    {
        $raw = "Halo\n[[REKOMENDASI]]{\"items\":[{\"type\":\"project\",\"id\":9},{\"type\":\"kit\",\"id\":3},{\"type\":\"komponen\",\"id\":7}]}[[/REKOMENDASI]]";

        $parsed = (new AiAssistantService())->parseReply($raw);

        $this->assertSame('Halo', $parsed['text']);
        $this->assertSame([
            ['type' => 'project', 'id' => 9],
            ['type' => 'kit', 'id' => 3],
            ['type' => 'component', 'id' => 7],
        ], $parsed['items']);
    }

    public function test_parse_reply_supports_fenced_recommended_items_json(): void
    {
        $raw = "Teks\n```json\n{\"recommended_items\":[{\"type\":\"kit\",\"id\":2}]}\n```";

        $parsed = (new AiAssistantService())->parseReply($raw);

        $this->assertSame('Teks', $parsed['text']);
        $this->assertSame([['type' => 'kit', 'id' => 2]], $parsed['items']);
    }

    public function test_parse_reply_drops_unterminated_block_and_ignores_garbage(): void
    {
        $service = new AiAssistantService();

        $this->assertSame('Isi', $service->parseReply('Isi [[REKOMENDASI]]{"items"')['text']);
        $this->assertSame([], $service->parseReply('Isi [[REKOMENDASI]]bukan json[[/REKOMENDASI]]')['items']);
        $this->assertSame(['text' => 'Tanpa blok', 'items' => []], $service->parseReply('Tanpa blok'));
    }

    public function test_make_title_uses_three_to_five_words(): void
    {
        $title = (new AiAssistantService())->makeTitle('Tolong bantu saya bikin sistem irigasi otomatis pakai ESP32');

        $this->assertSame('Bikin sistem irigasi otomatis pakai', $title);
        $this->assertSame('Obrolan baru', (new AiAssistantService())->makeTitle('???'));
    }
}
