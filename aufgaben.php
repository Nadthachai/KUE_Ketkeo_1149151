<?php
$conn = new mysqli("localhost", "root", "", "aufgaben_db");

// 1.1 Neue Aufgabe speichern
if (isset($_POST['speichern'])) {
    $result = $conn->query("SELECT COUNT(*) AS n FROM Aufgaben");
    $n = $result->fetch_assoc()["n"] + 1;
    $id = "AUF-" . substr("0000" . $n, -4);
    $conn->query("INSERT INTO Aufgaben VALUES ('$id', '$_POST[modul]', '$_POST[referenz]', '$_POST[aufgabentext]', '$_POST[verwendung]', 0)");
}

// 1.2 Status einer Aufgabe aktualisieren
if (isset($_POST['status_ändern'])) {
    $id = $_POST['aufgabe_id'];
    $status = $_POST['neuer_status'];
    $conn->query("UPDATE Aufgaben SET status=$status WHERE id='$id'");
}

// Filter aus GET-Parameter
$filter_modul = isset($_GET['modul']) ? $_GET['modul'] : "";
$filter_status = isset($_GET['status']) ? $_GET['status'] : "";

// SQL mit Filter
$sql = "SELECT * FROM Aufgaben WHERE 1=1";
if ($filter_modul !== "")
    $sql .= " AND modul='$filter_modul'";
if ($filter_status !== "")
    $sql .= " AND status=$filter_status";

$aufgaben = $conn->query($sql);
$anzahl = $aufgaben->num_rows;

// Alle Module ohne Duplikate für Filter-Dropdown 
$module = $conn->query("SELECT DISTINCT modul FROM Aufgaben ORDER BY modul");
?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <title>Aufgabenverwaltung</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Aufgabenverwaltung</h1>

    <!-- 1.1 Neue Aufgabe erfassen -->
    <h2>Neue Aufgabe erfassen</h2>
    <div class="formular">
        <form method="POST">
            <label>Modul (3 Zeichen):</label>
            <input type="text" name="modul" maxlength="3" placeholder="z.B. PR3" required />

            <label>Referenznummer:</label>
            <input type="text" name="referenz" maxlength="6" placeholder="z.B. A00123" required />

            <label>Aufgabenstellung:</label>
            <textarea name="aufgabentext" placeholder="Aufgabentext eingeben..." required></textarea>

            <label>Verwendungsdatum:</label>
            <input type="date" name="verwendung" required />

            <button type="submit" name="speichern">Aufgabe speichern</button>
        </form>
    </div>

    <!-- 1.2 Filter nach Modul und Status -->
    <h2>Gespeicherte Aufgaben</h2>
    <form method="GET">
        <div class="filter">

            <label>Modul:</label>
            <select name="modul">
                <option value="">– Alle Module –</option>
                <?php
                // Alle vorhandenen Module als Optionen anzeigen
                while ($m = $module->fetch_assoc()): ?>
                    <option value="<?php echo $m["modul"]; ?>" <?php echo $filter_modul === $m["modul"] ? "selected" : ""; ?>>
                        <?php echo $m["modul"]; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Status:</label>
            <select name="status">
                <option value="">– Alle Status –</option>
                <option value="0" <?php if ($filter_status === "0")
                    echo "selected"; ?>>0 – offen</option>
                <option value="1" <?php if ($filter_status === "1")
                    echo "selected"; ?>>1 – verwendet</option>
                <option value="2" <?php if ($filter_status === "2")
                    echo "selected"; ?>>2 – ersetzt</option>
            </select>

            <button type="submit">Filtern</button>
            <a href="?"> <button type="button" class="btn-reset">Zurücksetzen</button></a>
        </div>
    </form>

    <p class="anzahl">Anzahl Aufgaben: <?php echo $anzahl; ?></p>

    <?php if ($anzahl > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Modul</th>
                <th>Referenz</th>
                <th>Aufgabentext</th>
                <th>Verwendung</th>
                <th>Status</th>
                <th>Status ändern</th>
            </tr>
            <?php while ($a = $aufgaben->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $a["id"]; ?></td>
                    <td><?php echo $a["modul"]; ?></td>
                    <td><?php echo $a["referenz"]; ?></td>
                    <td><?php echo $a["aufgabentext"]; ?></td>
                    <td><?php echo $a["verwendung"]; ?></td>
                    <td>
                        <?php
                        if ($a["status"] == 0)
                            echo "<span class='status-0'>0 offen</span>";
                        elseif ($a["status"] == 1)
                            echo "<span class='status-1'>1 verwendet</span>";
                        else
                            echo "<span class='status-2'>2 ersetzt</span>";
                        ?>
                    </td>

                    <!-- 1.2 Status direkt in der Zeile ändern -->
                    <td>
                        <form method="POST">
                            <input type="hidden" name="aufgabe_id" value="<?php echo $a["id"]; ?>" />
                            <div class="status-form">
                                <select name="neuer_status">
                                    <option value="0" <?php if ($a["status"] == 0)
                                        echo "selected"; ?>>0 offen</option>
                                    <option value="1" <?php if ($a["status"] == 1)
                                        echo "selected"; ?>>1 verwendet</option>
                                    <option value="2" <?php if ($a["status"] == 2)
                                        echo "selected"; ?>>2 ersetzt</option>
                                </select>
                                <button type="submit" name="status_ändern">✓</button>
                            </div>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Keine Aufgaben gefunden.</p>
    <?php endif; ?>

</body>

</html>
