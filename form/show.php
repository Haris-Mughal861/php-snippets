<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require("config2.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $name = $_POST['name'] ?? '';

    $email = $_POST['email'] ?? '';


    $number = $_POST['number'] ?? '';

    if (!empty($name) && !empty($email) && !empty($number)) {

        try {
            $stmt = $conn->prepare("INSERT INTO submissions (name, email, number) VALUES (:name, :email, :number)");
            
            $stmt->bindParam(':name', $name);

            $stmt->bindParam(':email', $email);

            $stmt->bindParam(':number', $number);

            if ($stmt->execute()) {

                echo "<script>alert('Data added successfully!');</script>";
            } else {
               echo $error = $stmt->errorInfo();

                echo "<p style='color:red;'>Insert failed: " . $error[2] . "</p>";
            }
        } catch (PDOException $e) {

            echo "<p style='color:red;'> DB Error: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p style='color:red;'> All fields are required.</p>";

    }
}


try {
    $stmt = $conn->prepare("SELECT * FROM submissions ORDER BY id DESC");

    $stmt->execute();

    
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "<p style='color:red;' Fetch error: " . $e->getMessage() . "</p>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submitted Data</title>
    <style>
        table {
            margin: 30px auto;
            width: 80%;
            border-collapse: collapse;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: lightgreen;
            color: white;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<h2>All Submitted Records</h2>

<?php if (!empty($results)): ?>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Number</th>
    </tr>
    <?php foreach ($results as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['number']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php else: ?>
    <p style="text-align:center;">No records found.</p>
<?php endif; ?>

</body>
</html>
