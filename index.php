<?php 
$percorso = 'data/users.csv';

// Se è stato inviato il form, aggiungiamo una nuova riga
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $cognome = $_POST['cognome'] ?? '';
    $email = $_POST['email'] ?? '';
    $data_di_nascita = $_POST['data_di_nascita'] ?? '';
    $indirizzo = $_POST['indirizzo'] ?? '';
    $citta = $_POST['citta'] ?? '';
    $provincia = $_POST['provincia'] ?? '';

    // Calcolo ID progressivo leggendo quante righe già esistono
    $handle = fopen($percorso, 'r');
    $id = 0; // valore di default
    while (fgetcsv($handle, 0, ',', '"', '\\') !== false) {
        $id++;
    }
    fclose($handle);

    // Aggiungiamo la nuova riga al CSV con l'ID
    $handle = fopen($percorso, 'a');
    fputcsv($handle, [$id, $nome, $cognome, $email, $data_di_nascita,$indirizzo, $citta, $provincia], ',', '"', '\\');
    fclose($handle);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Visualizzazione della tabella
$handle = fopen($percorso, 'r');
echo "<table border='1' cellpadding='5' cellspacing='0'>";
while (($riga = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
    echo "<tr>";
    foreach ($riga as $cella) {
        echo "<td>" . htmlspecialchars($cella ?? '') . "</td>";
    }
    echo "</tr>";
}
echo "</table>";
fclose($handle);
?>

<!-- Form per aggiungere nuovi utenti -->
<form method="post" style="margin-top: 15px;">
    <input type="text" name="nome" placeholder="Nome" required>
    <input type="text" name="cognome" placeholder="Cognome" required>
    <input type="text" name="email" placeholder="Email" required>
    <input type="date" name="data_di_nascita" required>
    <input type="text" name="indirizzo" placeholder="indirizzo" required>
    <input type="text" name="citta" placeholder="Città" required>
    <input type="text" name="provincia" placeholder="Provincia" required>
    <input type="submit" value="Aggiungi Utente">
</form>
