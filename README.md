# Skena — bileta teatri

[Harta e projektit, diagramet dhe raporti i kontrollit](docs/projekti.html) · [Lista e skedarëve](docs/struktura.md) · [Testimi](tests/checklist.md)

Aktivizo MySQL në XAMPP. Në PowerShell, nga dosja e projektit, ekzekuto
`C:\xampp\php\php.exe -S 127.0.0.1:8765 -t public router.php` dhe hap http://127.0.0.1:8765/.
Mund të përdorësh edhe start.ps1. `public/` është rrënja e dokumenteve; konfigurimi dhe të dhënat private qëndrojnë jashtë saj.
Në Apache kërkohet AllowOverride për rregullat .htaccess. Mos publiko konfigurimin lokal në internet.
Në SillyDev, aktivizo Always use HTTPS dhe te Settings → Folders without PHP shto `/uploads`; hosti nuk lexon `.htaccess`. Skedari `public/_headers` vendos titujt e sigurisë për faqet statike.

## Databaza
Përdoret teatri ekzistues. Vetëm për një instalim të ri importo në phpMyAdmin skedarët SQL të database/ sipas rendit 01–04. Skema, procedurat, trigger-at dhe të dhënat demo ndodhen në këta katër skedarë.
Konfigurimi lexon kredencialet nga database/.env; variablat e mjedisit THEATRE_DB_HOST, THEATRE_DB, THEATRE_USER dhe THEATRE_PASSWORD kanë përparësi. Kopjo database/.env.example te database/.env dhe plotëso vlerat. Skedari .env përjashtohet nga Git; krijoje veçmas në host ose përdor variablat e tij të mjedisit. Ruaj një kopje private të config/key.bin bashkë me kopjet rezervë të databazës. Pa atë çelës nuk lexohen kodet ekzistuese.

Për administrator të ri përdor një adresë të papërdorur dhe ruaj fjalëkalimin që shfaqet një herë.
```powershell
C:\xampp\php\php.exe tools\create-user.php "Emri Mbiemri" admin@example.com admin
```

## Organizimi
- public/index.php, public/shows.php dhe public/show-details.php shfaqin programin. Kërkimi sipas titullit, zhanrit dhe datës merr frymëzim nga [London Theatre Direct](https://www.londontheatredirect.com/).
- public/register.php, public/login.php dhe public/logout.php menaxhojnë llogaritë.
- public/buy-ticket.php dhe public/my-tickets.php përdorin procedurat transaksionale. Biletat kanë ulëse të numëruara dhe nuk përfshijnë pagesë reale.
- public/admin/ përmban menaxhimin e pjesëve, orareve, rezervimeve dhe historikut.
- includes/ përmban fragmentet e faqes, autorizimin, filtrat, enkriptimin dhe punën me skedarë.
- public/assets/ përmban ilustrimet SVG, CSS dhe llogaritjen e çmimit me JavaScript. public/uploads/posters/ mban posterët e ngarkuar.
- data/ mban tekstin informues, mesazhet lokale dhe dëftesat. Kontakti nuk dërgon email.
- tests/ përmban provat HTTP. tools/ mban komandat CLI.

## Programi, rezervimet dhe ofertat
Skedari 01 krijon tabelat e pjesëve, shfaqjeve, rezervimeve, ulëseve, ofertave, vlerësimeve dhe historikut. Skedari 02 krijon pamjen programi_me_oferta dhe procedurat për rezervim, anulim dhe listën e biletave personale. Skedari 03 regjistron historikun, liron ulëset pas anulimit dhe kontrollon moshën. Skedari 04 shton programin demo, oraret dhe ofertat. Ulëset ndahen në rreshta me nga dhjetë vende; dy rreshtat e fundit janë VIP me çmim 50% më të lartë. Blerjet ekzistuese ruajnë totalin fillestar. Nëse çmimi ndryshon para konfirmimit, kërkohet konfirmim i ri.

Fotografitë e London Theatre Direct ruhen lokalisht në public/assets/art. Burimet individuale janë te public/about.php. Kontrollo lejet e përdorimit para publikimit. Për Shkaba përdoret një ilustrim nga një komedi tjetër.

## Datëlindja
Datëlindja ruhet te llogaria dhe mosha minimale kontrollohet sipas ditës së shfaqjes para regjistrimit të rezervimit. Llogaria duhet të ketë datëlindje përpara blerjes kur shfaqja ka kufi moshe.

## Ulëset VIP
Dy rreshtat e fundit kanë ulëse VIP të grupuara në çifte, me përzgjedhje individuale. Çmimi për ulëse është 1.5 herë çmimi pas ofertës, i rrumbullakosur në cent. Rezervimet e mëparshme ruajnë vlerën e tyre.

## Paneli i administratorit
Hap public/admin/dashboard.php për statistikat e gjithë periudhës. Biletat dhe të hyrat janë shumat e sasisë dhe totalit të rezervimeve të konfirmuara. Numri i përdoruesve përjashton administratorët. Te public/admin/users.php mund të kërkosh dhe të çaktivizosh ose riaktivizosh llogaritë e zakonshme. Te public/admin/reviews.php mund të fshehësh, të rikthesh ose të fshish një vlerësim.

## Gjuhët
Shqipja është gjuha fillestare. Zgjedhja Shqip / English ruhet në cookie skena_lang për një vit. Tekstet standarde dhe përshkrimet e programit demo përkthehen nga includes/en.php. Për përmbajtje të re, shto tekstin origjinal dhe përkthimin në këtë skedar. Komentet dhe të dhënat personale mbeten origjinale.

## Hyrja
Regjistrimi publik krijon vetëm llogari të zakonshme me emër përdoruesi unik. Hyrja pranon emrin e përdoruesit ose emailin.

## Vlerësimet
Çdo llogari aktive mund të japë 1–5 yje për një pjesë, me koment opsional deri në 1000 karaktere. Çelësi i përbashkët i pjesës dhe përdoruesit shmang përsëritjet. Autori mund ta ndryshojë ose ta fshijë vlerësimin. Emri, yjet dhe komenti janë publikë. Nuk kërkohet blerje bilete.

## Demonstrimi
Kërko një pjesë, hap orarin, regjistrohu, hyr dhe konfirmo dy bileta. Kontrollo kodin dhe anulo rezervimin. Hyr si administrator dhe krahaso historikun me vendet e lira. Procedurat mirëmbajnë kapacitetin dhe trigger-at regjistrojnë ndryshimet.
