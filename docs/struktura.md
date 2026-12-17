# Skena · Struktura e projektit

[Analiza dhe diagramet](projekti.html)

## Faqet publike dhe llogaria

| Skedari ose grupi | Përgjegjësia |
|---|---|
| `index.php` | Merr oraret e ardhshme. Ndërton rotacionin, ofertat, lidhjet e zhanreve dhe kartat sipas kategorive. |
| `shows.php` | Filtron sipas datës, titullit dhe zhanrit. Kërkon titullin origjinal dhe përkthimin, pastaj grupon sipas muajit. |
| `show-details.php` | Lexon pjesën sipas id, merr të gjitha oraret e ardhshme, kufirin e moshës dhe vlerësimet. Ruhet pjesa e fundit në cookie. |
| `about.php` | Paraqet qëllimin e projektit, autorët, udhëzimet, përgjigjet dhe burimet e fotove. |
| `contact.php` | Kontrollon emailin dhe mesazhin deri në 2000 karaktere. Shton rresht në skedarin lokal të mesazheve. |
| `register.php` | Kontrollon emrin, username, datëlindjen, emailin e fjalëkalimin. Regjistron vetëm rolin perdorues. |
| `login.php` | Kërkon llogari aktive sipas emailit ose username. Verifikon hash-in, rigjeneron sesionin dhe rikthen faqen e kërkuar. |
| `logout.php` | Pranon POST me token. Zbraz sesionin, heq cookie-n e sesionit dhe kthen ballinën. |
| `profile.php` | Shfaq të dhënat e llogarisë. Ndryshon emrin, emailin dhe fjalëkalimin. Dy ndryshimet e fundit kërkojnë fjalëkalimin aktual. |
| `birth-date.php` | Plotëson datëlindjen vetëm kur është NULL, pastaj kthehet te profili ose rezervimi. |
| `buy-ticket.php` | Koordinon kontrollin e moshës, zgjedhjen e ulëseve, thirrjen e procedurës dhe dëftesën. |
| `my-tickets.php` | Kërkon hyrje dhe shfaq rezervimet e përdoruesit përmes includes/bookings.php. |
| `theme.php` | Ndërron temën e errët ose të çelët për 30 ditë përmes POST. |
| `403.php` | Faqja për veprime të palejuara. Statusin HTTP e cakton stopPage. |
| `404.php` | Faqja për burime që mungojnë. Përdoret edhe nga router.php. |
| `router.php` | Për serverin lokal PHP lejon vetëm faqet publike dhe skedarët statikë të pritshëm. Nuk përdoret nga Apache. |
| `start.ps1` | Nis PHP-në e XAMPP në 127.0.0.1 me port 8765. |
| `README.md` | Nisja, rendi i instalimit, kufizimet dhe udhëzimet e demonstrimit. |
| `.gitignore` | Përjashton çelësin, të dhënat private, fotot e ngarkuara dhe log-et nga Git. |

## Administrimi

| Skedari ose grupi | Përgjegjësia |
|---|---|
| `admin/dashboard.php` | Llogarit SUM(sasia) dhe SUM(totali) për statusin konfirmuar. Numëron klientët dhe vlerësimet. Rendit pesë pjesët me më shumë bileta. |
| `admin/new-show.php` | Krijon pjesën, orarin dhe ofertën opsionale në një transaksion. Heq foton e sapongarkuar nëse ruajtja dështon. |
| `admin/shows-manage.php` | Shton ose redakton përmbajtjen e pjesës dhe posterin. Nuk fshin pjesë me orare. Kontrollon zgjatjen e kohës. |
| `admin/performances-manage.php` | Lidh pjesën me sallën, datën, çmimin dhe kapacitetin. Orari me rezervime ruhet për historik. |
| `admin/offers.php` | Vendos zbritje deri në 90% për orarin. Zero e heq ofertën. Kontrollon çmimin pas rrumbullakimit. |
| `admin/bookings-list.php` | Pas kontrollit të rolit aktivizon pamjen e të gjitha rezervimeve dhe anulimin administrativ. |
| `admin/audit-history.php` | Lexon historinë e krijimit, ndryshimit dhe fshirjes së rezervimeve nga trigger-at. |
| `admin/users.php` | Kërkon sipas emrit, username ose emailit. Aktivizon dhe çaktivizon vetëm llogaritë e klientëve. |
| `admin/reviews.php` | Filtron, fsheh, ripublikon ose fshin vlerësime sipas pjesës dhe autorit. |

## Kodi i përbashkët

| Skedari ose grupi | Përgjegjësia |
|---|---|
| `includes/bootstrap.php` | Përcakton zonën Europe/Berlin dhe adresën bazë. Ngarkon funksionet, gjuhën, lidhjen PDO, sesionin, id dhe temën. |
| `includes/error-handler.php` | Regjistron gabimet në log. Përjashtimet japin përgjigje 500 me tekst të shkurtër. |
| `includes/functions.php` | Ndihmësit sql, rows, e, go dhe stopPage. Formatimi i datave, posteri, kodi i ulëses, programi dhe çmimi. |
| `includes/filters.php` | Kontrollon tipat, kufijtë numerikë, emailin, tekstin, fjalëkalimin, datëlindjen dhe moshën në ditën e shfaqjes. |
| `includes/auth.php` | Sesioni skadon pas 30 minutash pasiviteti. Kontrollon tokenin CSRF, gjendjen e llogarisë dhe rolin në çdo kërkesë. |
| `includes/checkout.php` | Lexon orarin, mban deri në 10 formularë në sesion, konsumon kodin një herë, kontrollon ulëset dhe thërret procedurën. |
| `includes/scheduling.php` | Analizon datën e ardhshme dhe kontrollon mbivendosjet e orareve kur shtohet orar apo zgjatet pjesa. |
| `includes/crypto.php` | Gjeneron çelës lokal herën e parë. Përdor AES-256-GCM për kodet e biletave dhe verifikon etiketën gjatë leximit. |
| `includes/file-tools.php` | Shkruan rreshta JSON me LOCK_EX. Kontrollon madhësinë, MIME, prapashtesën dhe imazhin para ruajtjes me emër të rastësishëm. |
| `includes/language.php` | Zgjedh sq ose en. Cookie skena_lang zgjat një vit. Ndërrimi i gjuhës mban parametrat e faqes. |
| `includes/en.php` | Fjalori shqip–anglisht për tekstet fikse dhe programin demonstrues. Për tekstet e reja kërkohet përkthim. |
| `includes/header.php` | Hap dokumentin HTML, vendos gjuhën e temën, lidh CSS dhe JavaScript dhe paraqet mesazhet. |
| `includes/menu.php` | Përgatit lidhjet e vizitorit, klientit dhe administratorit. Autorizimi zbatohet edhe në server. |
| `includes/footer.php` | Kontakti, viti dhe formulari i temës. Mbyll faqen. |
| `includes/account-form.php` | Formular i përbashkët për hyrjen dhe regjistrimin me fusha shtesë sipas rastit. |
| `includes/birth-field.php` | Kontrolli date me kufi maksimal sot, i përdorur në dy formularë. |
| `includes/carousel.php` | Përzgjedh deri në gjashtë prezantime. I jep përparësi pjesës më të re me foto dhe vende të lira. |
| `includes/cards.php` | Paraqet posterin, zhanrin, moshën, kohëzgjatjen, mesataren, orarin dhe çmimin. |
| `includes/search.php` | Formular GET për titullin, zhanrin dhe datën. Mban zgjedhjen gjatë ndryshimit të gjuhës. |
| `includes/genres.php` | Krijon lidhje për zhanret që gjenden në program. |
| `includes/offers.php` | Rendit ofertat me vende të lira. Çdo kartë lidhet me orarin përkatës. |
| `includes/faq.php` | Pyetje të shpeshta për biletat, zbritjet dhe anulimet. |
| `includes/seat-picker.php` | Ndërton rreshta me 10 ulëse. Shënon vendet e zëna, dy rreshtat VIP, çmimet dhe totalin. |
| `includes/payment-demo.php` | Dy zgjedhje rezervimi. Kartela është ilustrim me të dhëna fiktive. Nuk kërkohen të dhëna bankare. |
| `includes/bookings.php` | Liston biletat dhe trajton anulimin. Grupon ulëset sipas rezervimit dhe shfaq QR-në dekorative për klientin. |
| `includes/reviews.php` | Përpunon shtimin, ndryshimin ose fshirjen nga autori. Merr komentet publike dhe llogarit mesataren. |
| `includes/review-section.php` | Vizaton yjet, komentin, butonat e autorit dhe listën publike. |

## Databaza sipas rendit të instalimit

| Skedari ose grupi | Përgjegjësia |
|---|---|
| `database/01-skema.sql` | Krijon teatri dhe pesë tabelat fillestare me çelësat, lidhjet dhe kufijtë. |
| `database/02-procedurat.sql` | Krijon procedurat fillestare për blerje, anulim, disponueshmëri, listën e programit dhe rezervimet personale. |
| `database/03-triggerat.sql` | Tre trigger-a për historikun pas INSERT, UPDATE dhe DELETE të rezervimeve. |
| `database/04-te-dhenat-demo.sql` | Katër pjesët dhe oraret fillestare. Datat varen nga dita e instalimit. |
| `database/05-ofertat.sql` | Krijon ofertat, pamjen programi_me_oferta dhe procedurën e hershme me verifikim çmimi. |
| `database/06-oferta-demo.sql` | Vendos zbritjet e tre orareve demo. |
| `database/07-uleset.sql` | Shton ulëset e numëruara dhe trigger-in e lirimit. Versioni i parë i procedurës për ulëse zëvendësohet në 12. |
| `database/08-programi.sql` | Shton shtatë pjesë dhe oraret e tyre. |
| `database/09-vleresimet.sql` | Lidh autorin me pjesën. Një vlerësim nga 1 deri në 5 për çdo çift. |
| `database/10-username.sql` | Shton emrin unik të përdoruesit. Llogaritë pa username mund të hyjnë me email. |
| `database/11-moderimi.sql` | Shton flamurin publik për fshehjen e vlerësimeve. |
| `database/12-vip.sql` | Shton vip dhe përkufizimin përfundimtar të sp_rezervo_uleset me shtesën 50%. |
| `database/13-mosha.sql` | Shton moshën minimale dhe përshkrimet e 11 pjesëve demo. |
| `database/14-datelindja.sql` | Shton datëlindjen dhe kontrollin e moshës para INSERT në rezervimet. |

## Pamja, konfigurimi dhe skedarët lokalë

| Skedari ose grupi | Përgjegjësia |
|---|---|
| `assets/css/style.css` | Ngjyrat, temat, pamja responsive, kartat, harta, profili, paneli dhe formularët. |
| `assets/js/main.js` | Rotacioni çdo 6.5 sekonda, pauza, përzgjedhja e ulëseve, totali në cent dhe etiketa e pagesës. |
| `assets/js/preview.js` | Paraqet foton lokale, titullin, datat, moshën dhe çmimin para publikimit. |
| `assets/art/` | crown.jpeg për Hamletin, bird.png për Shkaba, swan.jpeg për baletin dhe mask.jpeg për Rigoleton. Posterat e tjerë janë matilda.jpeg, mamma.jpeg, lion.jpeg, wicked.jpeg, les.png, mouse.jpeg dhe witness.jpeg. |
| `assets/art/*.svg` | bird, crown, mask dhe swan janë ilustrime rezervë. ticket-demo.svg është QR dekorative pa përmbajtje bilete. |
| `config/database.php` | PDO me utf8mb4, përjashtime dhe prepared statements native. Lexon THEATRE_DB, THEATRE_USER dhe THEATRE_PASSWORD. |
| `config/key.bin` | Çelësi privat 32 bajte i kodeve të biletave. Duhet kopje rezervë private. Mos e shpërnda. |
| `data/about.txt` | Teksti hyrës i faqes Rreth nesh. |
| `data/messages.txt` | Krijohet pas kontaktit të parë. Çdo rresht mban kohën, emailin dhe mesazhin. |
| `data/receipts/` | Skedarë privatë me numrin e rezervimit, orarin, sasinë, totalin, kohën dhe vendet. Dëftesa pasqyron momentin e blerjes. |
| `uploads/posters/` | Fotot JPG ose PNG të ngarkuara nga administratori. Në DB ruhet emri i skedarit. |
| `uploads/.htaccess` | Çaktivizon listimin e dosjes dhe bllokon skriptet PHP në Apache. |
| `Dosjet private / .htaccess` | config, data, database, docs, includes, tests dhe tools bllokojnë qasjen direkte në Apache kur AllowOverride është aktiv. |
| `.gitkeep` | Mban data/receipts dhe uploads/posters në strukturë kur janë bosh. |
| `tools/create-user.php` | Komandë CLI për krijimin e një llogarie me emër, email dhe rol. Kthen një fjalëkalim të rastësishëm. |
| `tools/export-schema.php` | Eksporton skemën aktuale në dalje standarde. Nuk përfshin përdorues ose rezervime. Importohet në një DB bosh të zgjedhur. |
| `tests/run-tests.php` | Kërkesa HTTP me cookie, kontrolle të databazës dhe pohime të rezultateve. Lejon vetëm emrin e DB të provës. |
| `tests/checklist.md` | Përgatitja e provës së izoluar dhe kontrollet e mbetura manuale. |
| `docs/projekti.html` | Raporti vizual me diagramet dhe inventarin. Hapet pa internet. |
| `docs/struktura.md` | Inventari i kërkueshëm si tekst me emrat e skedarëve dhe përgjegjësitë. |
