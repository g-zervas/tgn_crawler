<?php

    namespace App;

    final class Fetcher
    {
        public function __construct(private Logger $logger) {}

        public function getWithRetry(string $url, int $retries = 1): ?string
        {
            $attempt = 0;
            do {
                $attempt++;
                $html = $this->get($url);
                if ($html !== null) return $html;

                if ($attempt <= $retries) {
                    $this->logger->warn("Fetch failed (attempt $attempt), retrying: $url");
                }
            } while ($attempt <= $retries);

            return null;
        }

        public function get(string $url): ?string
        {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => 20,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_USERAGENT => 'MiniCrawler/1.0',
            ]);

            $body = curl_exec($ch);
            $err  = curl_error($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($body === false || $code >= 400) {
                $this->logger->error("HTTP error $code for $url" . ($err ? " | $err" : ""));
                return null;
            }

            return $body;
        }
    }

