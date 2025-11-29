<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q2</title>
</head>
<body>
    <?php
        $students = [
            "AI230101" => "Ali bin Abu",
            "AI230102" => "Siti Aminah",
            "AI230103" => "Nurul Izzah",
            "AI230104" => "Ahmad Faiz",
            "AI230105" => "John Tan"
        ];
    ?>

    <h2>Students List</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Matric</th>
            <th>Name</th>
        </tr>
        <?php foreach ($students as $matric => $studentName) : ?>
            <tr>
                <td><?php echo $matric; ?></td>
                <td><?php echo $studentName; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
