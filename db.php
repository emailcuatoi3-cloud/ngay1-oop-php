<?php
// $servername = "localhost";
// $username = "root";
// $password = "";
// $dbname = "php1_shopping";

// try {
//   $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
//   // set the PDO error mode to exception
//   $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//   $sql = "SELECT * from taikhoan";
//   $result = $conn -> query($sql);
//   $users = $result->fetchAll(PDO::FETCH_OBJ);
//   foreach ($result -> fetchAll() as $user) {
//     echo $user['username'] ."<br>";
    
//   }
// //   cập nhật
// $spl_update = "UPDATE taikhoan set name='dung' where username='admin'";
// $result = $conn->exec($spl_update);
//   echo "Connected successfully";
// } catch(PDOException $e) {
//   echo "Connection failed: " . $e->getMessage();
// }



$servername = "localhost";
$username = "root";
$password = "";
$dbname = "php1_shopping";

try {

    $conn = new PDO(
        "mysql:host=$servername;dbname=$dbname",
        $username,
        $password
    );

    // bật chế độ báo lỗi
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // lấy dữ liệu
    $sql = "SELECT * FROM taikhoan";
    $result = $conn->query($sql);

    // fetch dữ liệu 1 lần duy nhất
    $users = $result->fetchAll(PDO::FETCH_OBJ);

    // hiển thị
    foreach ($users as $user) {
        echo $user->username . "<br>";
    }

    // cập nhật
    $sql_update = "UPDATE taikhoan 
               SET password='123456'
               WHERE username='ADMIN'";

    $row = $conn->exec($sql_update);

    echo "Cập nhật thành công: $row dòng";
    echo "<br>";

    #prepare
    // b1 -> statement
    $sql_login = "select * from taikhoan where username =:username and password =:password";
    $stmt = $conn->prepare($sql_login);
    $stmt->execute(
        array(
            'username' => 'admin',
            'password' => '123456'
        )
    );

    // lấy 1 dòng dữ liệu
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user != NULL){
    echo "Đăng nhập thành công";
    }else{
    echo "Sai tài khoản hoặc mật khẩu";
    }

    } catch(PDOException $e) {

    echo "Connection failed: " . $e->getMessage();
}
?>