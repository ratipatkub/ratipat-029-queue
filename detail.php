<html>

<head>
    <title>029-ratipat</title>
</head>

<body>

    <?php
    if (isset($_GET["patient_ID"])) {
        $strCustomerID = $_GET["patient_ID"];
    }
    echo $strCustomerID;

    require "conn.php";
    $sql = "SELECT * FROM patient WHERE patient_ID = ?";
    $params =  array($strCustomerID);
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>
    <table width="300" border="1">
        <tr>
            <th width="325">รหัสผู้ป่วย</th>
            <td width="240"><?php echo $result["patient_ID"]; ?></td>
        </tr>

        <tr>
            <th width="130">ชื่อ</th>
            <td><?php echo $result["patient_name"]; ?></td>
        </tr>
        <tr>
            <th width="130">เพศ</th>
            <td><?php echo $result["patient_gender"]; ?></td>
        </tr>

        <tr>
            <th width="130">รูปภาพ</th>
            <td><?php echo $result["patient_picture"]; ?></td>
        </tr>
    </table>
    <?php
    $conn = null;
    ?>
</body>

</html>