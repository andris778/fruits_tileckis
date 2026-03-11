<?php require "views/components/header.php"; ?>
<?php require "views/components/navbar.php"; ?>
    <h1><?= htmlspecialchars($fruit["augli"]) ?></h1>

    <a href="/edit?id=<?= $fruit["id"] ?>">Rediģēt augli</a>

    <!-- 1. DZĒŠANAS FORMA -->
    <form method="POST" action="/delete" onsubmit="return confirm('Vai tiešām vēlies dzēst šo ierakstu?');">
        <input type="hidden" name="id" value="<?= $fruit['id'] ?>">
        <button type="submit">
            Dzēst augli
        </button>
    </form>

<?php require "views/components/footer.php"; ?>