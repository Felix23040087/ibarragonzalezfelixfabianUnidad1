<?php include 'includes/header.php'; ?>

<h2>Resultados</h2>

<?php
echo "Buscaste: "
. htmlspecialchars($_GET['q']);
?>

<?php include 'includes/footer.php'; ?>