# Verifikimi
Puno në një kopje të veçantë të dosjes pa çelësa, dëftesa ose të dhëna personale.
Krijo një databazë bosh skena_qa_61217 dhe importo katër skedarët nga database/ me emrin teatri të zëvendësuar me skena_qa_61217. Në të dy terminalet vendos $env:THEATRE_DB='skena_qa_61217'. Nise serverin e testimit në 127.0.0.1:8766 me `C:\xampp\php\php.exe -S 127.0.0.1:8766 -t public router.php`. Në terminalin tjetër ekzekuto C:\xampp\php\php.exe tests/run-tests.php. Testet shtojnë të dhëna demonstrimi.

U provuan krijimi, ndryshimi dhe fshirja e vlerësimit, bllokimi i vizitorëve, kufiri i yjeve, zgjedhja e ulëseve, refuzimi i ulëses së zënë, lirimi pas anulimit, regjistrimi, hyrja, rolet, CSRF, sasitë 0 dhe 11, kapaciteti, blerja, anulimi, auditi, shtimi e fshirja e pjesës dhe orarit, refuzimi i një posteri të rremë dhe dalja.

Kontrolle të shtuara më 17 dhjetor 2026

- Hapja e dy formularëve të ndryshëm pa prishur rezervimin e parë. Prova e dytë me të njëjtin kod formulari duhet refuzuar.
- Refuzimi i orarit të mbivendosur në të njëjtën sallë.
- Anglishtja dhe shqipja, kufiri në ditëlindje, biletat VIP, moderimi, paneli dhe ndryshimi i profilit.

Kontrolle manuale shtesë
- Provo një skedar mbi 2 MB. Publikimi me JPG të vlefshëm provohet automatikisht.
- Verifiko kontaktin dhe ndryshimin e temës pas rihapjes.
- Provo dy kërkesa njëkohësisht për vendin e fundit.
- Verifiko bllokimin e config/ dhe data/ në Apache para publikimit.
