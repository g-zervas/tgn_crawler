<?php

    require __DIR__ . '/vendor/autoload.php';

    use App\Crawler;
    use App\Logger;
    use App\Repository;

    $urlsFile = __DIR__ . '/urls.txt';
    if (!file_exists($urlsFile)) {
        echo "urls.txt not found.\n";
        exit(1);
    }

    $urls = file($urlsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if (empty($urls)) {
        echo "No URLs provided in urls.txt\n";
        exit(0);
    }

    $logger  = new Logger(__DIR__ . '/log.txt');
    $repo    = new Repository(__DIR__ . '/products.sqlite', $logger);
    $crawler = new Crawler($repo, $logger);

    try {
        $crawler->run($urls);
        echo "Done.\n";
    } catch (Throwable $e) {
        $logger->error('Fatal error: ' . $e->getMessage());
        echo "Fatal error. Check log.txt\n";
    }
