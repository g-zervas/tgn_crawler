# Mini PHP Web Crawler

CLI εφαρμογή σε **PHP 8**, η οποία συλλέγει δεδομένα προϊόντων τα επεξεργάζεται και τα αποθηκεύει σε βάση δεδομένων **SQLite**. Ο parser είναι προσαρμοσμένος αποκλειστικά για το kotsovolos.gr.

---
## Λειτουργικότητα

- Διαβάζει URLs προϊόντων από αρχείο (`urls.txt`)
- Κάνει fetch των σελίδων με **cURL**
- Κάνει parsing HTML με **simple_html_dom**
- Εξάγει:
  - Τίτλο προϊόντος
  - Τιμή (με σύμβολο νομίσματος)
  - Διαθεσιμότητα (ακριβώς όπως εμφανίζεται στο site)
- Αποθηκεύει τα δεδομένα σε **SQLite database**
- Καταγράφει σε αρχείο log:
  - Αποτυχημένα requests
  - Ελλιπή πεδία
- Retry μίας φοράς σε αποτυχημένο request
---

## Απαιτήσεις

- PHP **8.0+**
- Composer
- SQLite (περιλαμβάνεται από προεπιλογή στην PHP)

---

## Δομή
tgn_crawler/
├── src/
│   ├── Crawler.php
│   ├── Fetcher.php
│   ├── Parser.php
│   ├── Repository.php
│   └── Logger.php
├── crawl.php
├── urls.txt
├── products.sqlite
├── log.txt
├── composer.json
└── README.md

## Εγκατάσταση

1. Κλωνοποίηση του repository:
   ```bash
   git clone <repository-url>
   cd tgn_crawler
   
## Εκτέλεση

Από τον φάκελο του project:

php crawl.php

Σημείωση: Ο parser είναι προσαρμοσμένος αποκλειστικά για το kotsovolos.gr.

