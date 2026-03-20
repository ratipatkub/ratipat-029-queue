<html>

<head>
    <title>029-ratipat</title>
</head>

<body>
    <h1>ฟอร์มเพิ่มข้อมูลคิว</h1>
    <form action="addqueue.php" method="POST">

        <input type="date" placeholder="วันที่จองรับการรักษา" name="admission_date">
        <br> <br>
        <input type="text" placeholder="หมายเลขคิว" name="reservation_code">
        <br> <br>
        <input type="text" placeholder="รหัสผู้ป่วย" name="patient_ID">
        <br> <br>
        <input type="submit" value="Submit">
    </form>
</body>



</html>

<?php
if (isset($_POST['admission_date']) && isset($_POST['reservation_code'])) :
    echo "<br>" . $_POST['admission_date'] . $_POST['reservation_code'] . $_POST['patient_ID'];

    require 'conn.php';

    $sql = "insert into reservation values(:admission_date, :reservation_code, :patient_ID)";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':admission_date', $_POST['admission_date']);
    $stmt->bindParam(':reservation_code', $_POST['reservation_code']);
    $stmt->bindParam(':patient_ID', $_POST['patient_ID']);

    if ($stmt->execute()):
        $message = 'Suscessfully add queue';
    else :
        $message = 'Fail to add new queue';
    endif;
    echo $message;
    $conn = null;
endif;
?>