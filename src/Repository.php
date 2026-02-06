<?php

	namespace App;
	
	use PDO;

	final class Repository
	{
		private PDO $pdo;
		public function __construct(string $dbPath, private Logger $logger)
		{
			$this->pdo = new PDO('sqlite:' . $dbPath);
			$this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$this->init();
		}

		private function init(): void
		{
			$sql = <<<SQL
				CREATE TABLE IF NOT EXISTS products (
				id INTEGER PRIMARY KEY AUTOINCREMENT,
				url TEXT NOT NULL UNIQUE,
				title TEXT,
				price TEXT,
				availability TEXT,
				fetched_at TEXT NOT NULL
				);
			SQL;
			$this->pdo->exec($sql);
		}

		public function upsertProduct(array $row): void
		{
			$stmt = $this->pdo->prepare(
				"INSERT INTO products (url, title, price, availability, fetched_at)
				VALUES (:url, :title, :price, :availability, :fetched_at)
				ON CONFLICT(url) DO UPDATE SET
				title=excluded.title,
				price=excluded.price,
				availability=excluded.availability,
				fetched_at=excluded.fetched_at"
			);

			$stmt->execute([
				':url' => $row['url'],
				':title' => $row['title'],
				':price' => $row['price'],
				':availability' => $row['availability'],
				':fetched_at' => $row['fetched_at'],
			]);
		}
	}
