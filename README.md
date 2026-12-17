# Skena — bileta teatri

[Harta e projektit, diagramet dhe raporti i kontrollit](docs/projekti.html) · [Lista e skedarëve](docs/struktura.md) · [Testimi](tests/checklist.md)

Aktivizo MySQL në XAMPP. Në PowerShell, nga dosja e projektit, ekzekuto
`C:\xampp\php\php.exe -S 127.0.0.1:8765 router.php` dhe hap http://127.0.0.1:8765/.
Mund të përdorësh edhe start.ps1. Router-i bllokon qasjen publike në skedarët privatë.
Në Apache kërkohet AllowOverride për rregullat .htaccess. Mos publiko konfigurimin lokal në internet.

## Databaza
Përdoret teatri ekzistues. Vetëm për një instalim të ri importo në phpMyAdmin skedarët SQL të database/ sipas rendit 01–14. Procedurat dhe trigger-at rikrijohen gjatë importit.
Konfigurimi lokal lexon THEATRE_DB, THEATRE_USER dhe THEATRE_PASSWORD me vlerat standarde të XAMPP si parazgjedhje. Ruaj një kopje private të config/key.bin bashkë me kopjet rezervë të databazës. Pa atë çelës nuk lexohen kodet ekzistuese.

Për administrator të ri përdor një adresë të papërdorur dhe ruaj fjalëkalimin që shfaqet një herë.
```powershell
C:\xampp\php\php.exe tools\create-user.php "Emri Mbiemri" admin@example.com admin
```

## Organizimi
- index.php, shows.php dhe show-details.php shfaqin programin. Kërkimi sipas titullit, zhanrit dhe datës merr frymëzim nga [London Theatre Direct](https://www.londontheatredirect.com/).
- register.php, login.php dhe logout.php menaxhojnë llogaritë.
- buy-ticket.php dhe my-tickets.php përdorin procedurat transaksionale. Biletat kanë ulëse të numëruara dhe nuk përfshijnë pagesë reale.
- admin/ përmban menaxhimin e pjesëve, orareve, rezervimeve dhe historikut.
- includes/ përmban fragmentet e faqes, autorizimin, filtrat, enkriptimin dhe punën me skedarë.
- assets/ përmban ilustrimet SVG, CSS dhe llogaritjen e çmimit me JavaScript. uploads/posters/ mban posterët e ngarkuar.
- data/ mban tekstin informues, mesazhet lokale dhe dëftesat. Kontakti nuk dërgon email.
- tests/ përmban provat HTTP. tools/ mban komandat CLI.

## Ofertat dhe fotografitë
Skripti 05 krijon tabelën ofertat, pamjen programi_me_oferta dhe procedurën sp_rezervo_me_cmim. Skripti 07 shton procedurën që përdor faqja, sp_rezervo_uleset, tabelën uleset_rezervuara dhe trigger-in liro_uleset. Kërkohet MariaDB 10.6+ për JSON_TABLE. Ulëset ndahen në rreshta me nga dhjetë vende dhe ruhen gjatë konfirmimit. Skripti 08 shton shtatë pjesë me orare demonstrimi. Skripti 06 vendos zbritjet demo. Te Zbritjet, administratori cakton një përqindje sipas orarit ose vendos 0 për ta hequr. Blerjet ekzistuese ruajnë totalin fillestar. Nëse çmimi ndryshon para konfirmimit, kërkohet konfirmim i ri.

Fotografitë e London Theatre Direct ruhen lokalisht në assets/art. Burimet individuale janë te about.php. Kontrollo lejet e përdorimit para publikimit. Për Shkaba përdoret një ilustrim nga një komedi tjetër.

## Datëlindja
Skripti 14 shton datelindja dhe kontrollon moshën e blerësit para regjistrimit të rezervimit. Për llogaritë ekzistuese datëlindja plotësohet një herë para blerjes. Kufiri zbatohet sipas ditës së shfaqjes dhe datëlindjes së deklaruar.

## Ulëset VIP
Skripti 12 shton kolonën vip dhe përditëson procedurën e rezervimit. Dy rreshtat e fundit kanë ulëse VIP të grupuara në çifte, me përzgjedhje individuale. Çmimi për ulëse është 1.5 herë çmimi pas ofertës, i rrumbullakosur në cent. Rezervimet e mëparshme ruajnë vlerën e tyre.

## Paneli i administratorit
Hap admin/dashboard.php për statistikat e gjithë periudhës. Biletat dhe të hyrat janë shumat e sasisë dhe totalit të rezervimeve të konfirmuara. Numri i përdoruesve përjashton administratorët. Te admin/users.php mund të kërkosh dhe të çaktivizosh ose riaktivizosh llogaritë e zakonshme. Te admin/reviews.php mund të fshehësh, të rikthesh ose të fshish një vlerësim. Skripti 11 shton fushën publik.

## Gjuhët
Shqipja është gjuha fillestare. Zgjedhja Shqip / English ruhet në cookie skena_lang për një vit. Tekstet standarde dhe përshkrimet e programit demo përkthehen nga includes/en.php. Për përmbajtje të re, shto tekstin origjinal dhe përkthimin në këtë skedar. Komentet dhe të dhënat personale mbeten origjinale.

## Hyrja
Skripti 10 shton një emër unik përdoruesi. Regjistrimi publik krijon vetëm llogari të zakonshme. Hyrja pranon emrin e përdoruesit ose emailin. Llogaritë e krijuara vetëm me email vazhdojnë të funksionojnë.

## Vlerësimet
Skripti 09 krijon tabelën vleresimet. Çdo llogari aktive mund të japë 1–5 yje për një pjesë, me koment opsional deri në 1000 karaktere. Çelësi i përbashkët i pjesës dhe përdoruesit shmang përsëritjet. Autori mund ta ndryshojë ose ta fshijë vlerësimin. Emri, yjet dhe komenti janë publikë. Nuk kërkohet blerje bilete.

## Demonstrimi
Kërko një pjesë, hap orarin, regjistrohu, hyr dhe konfirmo dy bileta. Kontrollo kodin dhe anulo rezervimin. Hyr si administrator dhe krahaso historikun me vendet e lira. Procedurat mirëmbajnë kapacitetin dhe trigger-at regjistrojnë ndryshimet.
