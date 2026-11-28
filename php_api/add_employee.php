
<?php

header('Content-Type: application/json; charset=utf-8');

include 'condb.php';

$data = json_decode(file_get_contents("php://input"), true);

// ตรวจสอบว่ามีข้อมูล JSON ส่งมาหรือไม่
if (!is_array($data)) {
    echo json_encode([
        "success" => false,
        "message" => "ไม่พบข้อมูล JSON"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ตรวจสอบข้อมูลที่จำเป็น
$required = [
    'first_name',
    'last_name',
    'address',
    'phone',
    'image',
    'username',
    'password'
];

foreach ($required as $field) {
    if (!isset($data[$field]) || trim((string)$data[$field]) === '') {
        echo json_encode([
            "success" => false,
            "message" => "ข้อมูลไม่ครบ: " . $field
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

try {

    $sql = "INSERT INTO employees
            (first_name, last_name, address, phone, image, username, password)
            VALUES
            (:first_name, :last_name, :address, :phone, :image, :username, :password)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':first_name' => $data['first_name'],
        ':last_name'  => $data['last_name'],
        ':address'    => $data['address'],
        ':phone'      => $data['phone'],
        ':image'      => $data['image'],
        ':username'   => $data['username'],
        ':password'   => password_hash($data['password'], PASSWORD_DEFAULT)
    ]);

    echo json_encode([
        "success" => true,
        "message" => "เพิ่มข้อมูลเรียบร้อย"
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {

    echo json_encode([
        "success" => false,
        "message" => "เกิดข้อผิดพลาด: " . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

}
?>
