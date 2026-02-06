<?php

    namespace App;

    use voku\helper\HtmlDomParser;

    final class Parser
    {
        public function __construct(private Logger $logger) {}

        public function extract(string $url, string $html): array
        {
            $dom = HtmlDomParser::str_get_html($html);
            if (!$dom) {
                $this->logger->error("HTML parse failed for $url");
                return $this->empty();
            }

            return [
                'title'        => $this->title($dom),
                'price'        => $this->price($dom),
                'availability' => $this->availability($dom),
            ];
        }

        private function title($dom): ?string
        {
            return $this->text(
                $dom->findOne('h1')
                ?? $dom->findOne('meta[property="og:title"]')
            );
        }

        private function price($dom): ?string
        {
            $jsonNode = $dom->findOne('script#__NEXT_DATA__');
            if (!$jsonNode) return null;

            $json = json_decode((string)$jsonNode->text(), true);
            if (!is_array($json)) return null;

            $p = $json['props']['pageProps']['productDetails']['catalogEntryView'][0] ?? null;
            if (!is_array($p)) return null;

            $raw = $p['price_EUR'] ?? null; // π.χ. "599.0"
            if ($raw === null || $raw === '') return null;

            // format: 599.00 €
            $num = (float)$raw;
            return number_format($num, 2, '.', '') . ' €';
        }

        private function availability($dom): ?string
        {
            $node = $dom->findOne('#insider-availability .MuiChip-label');
            if (!$node) return null;

            $t = trim((string)$node->text());
            return $t === '' ? null : $t;
        }

        private function text($node): ?string
        {
            if (!$node) return null;
            $t = trim((string)$node->text());
            return $t === '' ? null : $t;
        }

        private function empty(): array
        {
            return ['title' => null, 'price' => null, 'availability' => null];
        }
    }
