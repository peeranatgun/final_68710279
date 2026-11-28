
<?php
include 'condb.php';

header("Content-Type: application/json; charset=UTF-8");

try {
    $method = $_SERVER['REQUEST_METHOD'];

    // โฟลเดอร์เก็บรูปภาพ
    $uploadDir = __DIR__ . '/uploads/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    // GET : แสดงข้อมูลพนักงาน
    if ($method === "GET") {

        $stmt = $conn->prepare(
            "SELECT * FROM employees ORDER BY emp_id DESC"
        );

        $stmt->execute();

        echo json_encode([
            "success" => true,
            "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ]);

    }

    // POST : เพิ่มหรือแก้ไขข้อมูล
    elseif ($method === "POST") {

        $data = $_POST;

        $emp_id = intval($data['emp_id'] ?? 0);

        $first_name = trim($data['first_name'] ?? '');
        $last_name = trim($data['last_name'] ?? '');
        $address = trim($data['address'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $username = trim($data['username'] ?? '');
        $password = $data['password'] ?? '';

        // ตรวจสอบข้อมูล
        if (
            $first_name === '' ||
            $last_name === '' ||
            $address === '' ||
            $phone === '' ||
            $username === ''
        ) {
            throw new Exception("กรุณากรอกข้อมูลให้ครบ");
        }

        // ตรวจสอบว่ามีการอัปโหลดรูปหรือไม่
        $image = '';

        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("อัปโหลดรูปภาพไม่สำเร็จ");
            }

            // ตรวจสอบชนิดไฟล์จริง
            $mime = mime_content_type($_FILES['image']['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mime])) {
                throw new Exception("อนุญาตเฉพาะไฟล์ JPG, PNG, GIF และ WEBP");
            }

            $image = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

            $destination = $uploadDir . $image;

            if (!move_uploaded_file(
                $_FILES['image']['tmp_name'],
                $destination
            )) {
                throw new Exception("ไม่สามารถบันทึกรูปภาพได้");
            }
        }

        // เพิ่มข้อมูลพนักงาน
        if ($emp_id === 0) {

            if ($password === '') {
                throw new Exception("กรุณากรอกรหัสผ่าน");
            }

            if ($image === '') {
                throw new Exception("กรุณาเลือกรูปภาพ");
            }

            $password_hash = password_hash(
                $password,
                PASSWORD_BCRYPT
            );

            $stmt = $conn->prepare("
                INSERT INTO employees
                (
                    first_name,
                    last_name,
                    address,
                    phone,
                    image,
                    username,
                    password
                )
                VALUES
                (
                    :first_name,
                    :last_name,
                    :address,
                    :phone,
                    :image,
                    :username,
                    :password
                )
            ");

            $stmt->execute([
                ':first_name' => $first_name,
                ':last_name' => $last_name,
                ':address' => $address,
                ':phone' => $phone,
                ':image' => $image,
                ':username' => $username,
                ':password' => $password_hash
            ]);

            echo json_encode([
                "success" => true,
                "message" => "เพิ่มข้อมูลพนักงานเรียบร้อย"
            ]);

        }

        // แก้ไขข้อมูลพนักงาน
        else {

            // ดึงข้อมูลเดิม
            $stmt = $conn->prepare(
                "SELECT image FROM employees WHERE emp_id = :id"
            );

            $stmt->execute([':id' => $emp_id]);

            $oldEmployee = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$oldEmployee) {
                throw new Exception("ไม่พบข้อมูลพนักงาน");
            }

            $oldImage = $oldEmployee['image'];

            // ถ้าไม่ได้เลือกรูปใหม่ ให้ใช้รูปเดิม
            if ($image === '') {
                $image = $oldImage;
            }

            if ($password !== '') {

                $password_hash = password_hash(
                    $password,
                    PASSWORD_BCRYPT
                );

                $sql = "
                    UPDATE employees SET
                        first_name = :first_name,
                        last_name = :last_name,
                        address = :address,
                        phone = :phone,
                        image = :image,
                        username = :username,
                        password = :password
                    WHERE emp_id = :id
                ";

            } else {

                $sql = "
                    UPDATE employees SET
                        first_name = :first_name,
                        last_name = :last_name,
                        address = :address,
                        phone = :phone,
                        image = :image,
                        username = :username
                    WHERE emp_id = :id
                ";
            }

            $stmt = $conn->prepare($sql);

            $params = [
                ':first_name' => $first_name,
                ':last_name' => $last_name,
                ':address' => $address,
                ':phone' => $phone,
                ':image' => $image,
                ':username' => $username,
                ':id' => $emp_id
            ];

            if ($password !== '') {
                $params[':password'] = $password_hash;
            }

            $stmt->execute($params);

            // ลบรูปเดิมเมื่ออัปโหลดรูปใหม่สำเร็จ
            if (
                $image !== $oldImage &&
                $oldImage !== ''
            ) {
                $oldPath = $uploadDir . basename($oldImage);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            echo json_encode([
                "success" => true,
                "message" => "แก้ไขข้อมูลพนักงานเรียบร้อย",
                "emp_id" => $emp_id
            ]);
        }
    }

    // DELETE : ลบข้อมูลพนักงาน
    elseif ($method === "DELETE") {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $emp_id = intval($data['emp_id'] ?? 0);

        if ($emp_id <= 0) {
            throw new Exception("ไม่พบค่า emp_id");
        }

        $stmt = $conn->prepare(
            "SELECT image FROM employees WHERE emp_id = :id"
        );

        $stmt->execute([':id' => $emp_id]);

        $employee = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$employee) {
            throw new Exception("ไม่พบข้อมูลพนักงาน");
        }

        $stmt = $conn->prepare(
            "DELETE FROM employees WHERE emp_id = :id"
        );

        $stmt->execute([':id' => $emp_id]);

        // ลบไฟล์รูปภาพ
        if (!empty($employee['image'])) {
            $imagePath = $uploadDir . basename($employee['image']);

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        echo json_encode([
            "success" => true,
            "message" => "ลบข้อมูลพนักงานเรียบร้อย"
        ]);

    }

    else {
        throw new Exception("Method ไม่ถูกต้อง");
    }

} catch (Throwable $e) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
