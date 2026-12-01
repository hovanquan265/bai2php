<?php
// Điểm vào: khởi tạo, xử lý yêu cầu (thêm / sửa / xóa), rồi hiển thị giao diện
session_start();
require __DIR__ . '/function.php';

if (!isset($_SESSION['product'])) {
    $_SESSION['product'] = array();
}

$error   = '';
$editing = false; // true khi đang ở chế độ sửa

// Xóa toàn bộ danh sách
if (isset($_GET['reset'])) {
    reset_products();
    redirect_self();
}

// Bấm "Sửa" trên một sản phẩm: ?edit=ID
$form = array('id' => '', 'name' => '', 'img' => '', 'price' => '');
if (isset($_GET['edit'])) {
    $item = find_product(trim($_GET['edit']));
    if ($item !== null) {
        $editing = true;
        $form = array(
            'id'    => $item['id'],
            'name'  => $item['name'],
            'img'   => $item['image'],
            'price' => $item['price']
        );
    }
}

// Xử lý các yêu cầu POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';
    $id     = trim($_POST['id'] ?? '');
    $name   = trim($_POST['name'] ?? '');
    $img    = trim($_POST['img'] ?? '');
    $price  = trim($_POST['price'] ?? '');

    if ($action === 'delete') {
        delete_product($id);
        redirect_self();
    }

    // Giữ lại dữ liệu vừa nhập nếu có lỗi
    $form = array('id' => $id, 'name' => $name, 'img' => $img, 'price' => $price);

    if ($action === 'update') {
        $editing = true;
        $error = validate_product($id, $name, $img, $price, false);
        if ($error === '' && find_product($id) === null) {
            $error = 'Không tìm thấy sản phẩm cần sửa.';
        }
        if ($error === '') {
            save_product($id, $name, $img, $price);
            redirect_self();
        }
    } else { // add
        $error = validate_product($id, $name, $img, $price, true);
        if ($error === '') {
            save_product($id, $name, $img, $price);
            redirect_self(); // Post/Redirect/Get: F5 không gửi lại form
        }
    }
}

$product = get_products();

require __DIR__ . '/view.php';