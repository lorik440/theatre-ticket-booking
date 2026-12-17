USE teatri;
SET NAMES utf8mb4;
ALTER TABLE pjeset ADD COLUMN IF NOT EXISTS mosha_min TINYINT UNSIGNED NULL;
-- Kufij demonstrues. Riimportimi ruan redaktimet e administratorit.
START TRANSACTION;
UPDATE pjeset SET mosha_min=14, pershkrimi='Pas vdekjes së të atit, Hamleti kthehet në Danimarkë dhe gjen xhaxhain në fron. Kur fantazma e mbretit i kërkon hakmarrje, princi vë në skenë një pjesë teatrale për të zbuluar të vërtetën.'
WHERE titulli='Hamleti' AND mosha_min IS NULL;
UPDATE pjeset SET mosha_min=10, pershkrimi='Një keqkuptim i vogël përhapet nga njëri fqinj te tjetri. Secili përpiqet ta rregullojë situatën sipas mënyrës së vet, derisa versionet e tyre të ngjarjes përplasen në një takim plot humor.'
WHERE titulli='Shkaba' AND mosha_min IS NULL;
UPDATE pjeset SET mosha_min=6, pershkrimi='Pranë liqenit, princi Zigfrid takon Odetën, një princeshë që magjia e kthen në mjellmë gjatë ditës. Në ballo, një mashtrim vë në provë premtimin e tij të dashurisë. Baleti shoqërohet nga muzika e Çajkovskit.'
WHERE titulli='Liqeni i Mjellmave' AND mosha_min IS NULL;
UPDATE pjeset SET mosha_min=14, pershkrimi='Në oborrin e Dukës së Mantovës, Rigoleto argëton fisnikët me talljet e tij. Kur vajza e tij, Xhilda, bie në dashuri me Dukën, përpjekja e të atit për ta mbrojtur merr një kthesë tragjike në operën e Verdit.'
WHERE titulli='Rigoleto' AND mosha_min IS NULL;
UPDATE pjeset SET mosha_min=6, pershkrimi='Matilda gjen strehë te librat dhe te mësuesja e saj, zonjusha Hani. Me zgjuarsi dhe një aftësi të pazakontë, ajo mbledh guximin për të sfiduar drejtoreshën që frikëson gjithë shkollën.'
WHERE titulli='Matilda' AND mosha_min IS NULL;
UPDATE pjeset SET mosha_min=8, pershkrimi='Në prag të dasmës, Sofi fton fshehurazi tre burra nga e kaluara e së ëmës. Ajo shpreson të zbulojë cili është babai i saj. Ritmet e ABBA-s shoqërojnë takimet e papritura në ishullin grek.'
WHERE titulli='Mamma Mia!' AND mosha_min IS NULL;
UPDATE pjeset SET mosha_min=6, pershkrimi='Pas humbjes së të atit, Simba largohet nga mbretëria dhe krijon miqësi të reja. Një takim me Nalën e shtyn të vendosë nëse është gati të kthehet. Maskat, kukullat skenike dhe këngët sjellin në skenë savanën afrikane.'
WHERE titulli='The Lion King' AND mosha_min IS NULL;
UPDATE pjeset SET mosha_min=8, pershkrimi='Shumë kohë para mbërritjes së Dorotisë në Oz, Elfaba dhe Glinda ndajnë një dhomë në universitet. Nga rivaliteti lind një miqësi që vihet në provë kur të dyja takojnë Magjistarin.'
WHERE titulli='Wicked' AND mosha_min IS NULL;
UPDATE pjeset SET mosha_min=12, pershkrimi='Pas vitesh në burg, Zhan Valzhani nis një jetë të re dhe merr përsipër të kujdeset për Kozetën. Ndërsa inspektori Zhaver e ndjek, rrugët e tyre kryqëzohen mes barrikadave të Parisit.'
WHERE titulli='Les Misérables' AND mosha_min IS NULL;
UPDATE pjeset SET mosha_min=12, pershkrimi='Dëbora izolon një grup të panjohurish në një bujtinë. Një polic mbërrin me lajmin e një vrasjeje dhe nis të marrë në pyetje mysafirët. Në misterin e Agatha Christie-t, edhe një këngë fëmijësh mund të jetë provë.'
WHERE titulli='Kurthi i miut' AND mosha_min IS NULL;
UPDATE pjeset SET mosha_min=12, pershkrimi='Leonard Voul akuzohet për vrasjen e një gruaje të pasur që i ka lënë trashëgiminë. Kur e shoqja thirret si dëshmitare e akuzës, çdo hollësi e historisë së tij vihet në dyshim.'
WHERE titulli='Dëshmitari i akuzës' AND mosha_min IS NULL;
COMMIT;
