<?php
    namespace App;

    final class Crawler
    {
        private Fetcher $fetcher;
        private Parser $parser;

        public function __construct(
            private Repository $repo,
            private Logger $logger
        ) {
            $this->fetcher = new Fetcher($this->logger);
            $this->parser  = new Parser($this->logger);
        }

        public function run(array $urls): void
        {
            foreach ($urls as $url) {
                $this->processOne($url);
            }
        }

        private function processOne(string $url): void
        {
            $html = $this->fetcher->getWithRetry($url, 1);
            if ($html === null) {
                $this->logger->error("Failed request: $url");
                return;
            }

            $data = $this->parser->extract($url, $html);

            foreach (['title','price','availability'] as $k) {
                if ($data[$k] === null || trim($data[$k]) === '') {
                    $this->logger->warn("Missing field '$k' for $url");
                }
            }

            $this->repo->upsertProduct([
                'url' => $url,
                'title' => $data['title'],
                'price' => $data['price'],
                'availability' => $data['availability'],
                'fetched_at' => date('c'),
            ]);
        }
    }

