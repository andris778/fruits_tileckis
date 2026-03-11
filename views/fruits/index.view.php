<?php require "views/components/header.php"; ?>
<?php require "views/components/navbar.php"; ?>
    <h1>Augļi</h1>

    <form>
        <label for="augli">Nosaukums satur:</label>
        <input name='search_query' value='<?= $_GET["search_query"] ?? "" ?>' />
        <button>Meklēt</button>
    </form>

<?php if (count($fruits) == 0) { 
   echo "<p>❌ Nav atrasts neviens ieraksts. 😭 Lūdzu, pamēģini citu vārdu vai frāzi 🐣</p>";
?>
<?php } else { ?>
    
<ul>
        <?php foreach($fruits as $fruit) { ?>
    <li> <a href="show?id=<?= $fruit["id"] ?>"><?php echo htmlspecialchars($fruit["augli"]) ?></a> </li>
        <?php } ?>
</ul>

    <?php } ?>
<?php require "views/components/footer.php"; ?>