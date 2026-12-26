</main>

<footer>
    <strong>◈ Skena</strong> &nbsp; © <?= date('Y') ?>
    <a href="<?= BASE ?>contact.php"><?= tr('Kontakt') ?></a>
    <form action="<?= BASE ?>theme.php" method="post">
        <?php token() ?>
        <button>
            <?= $lang === 'sq' ? 'Tema e ' : '' ?><?= $theme === 'dark' ? tr('çelët') : tr('errët') ?>
        </button>
    </form>
</footer>

</body>
</html>
