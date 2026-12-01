<?php
// Các hàm dùng chung

/** Escape dữ liệu trước khi in ra HTML */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** Chuyển hướng về chính trang này rồi dừng */
function redirect_self()
{
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

/** Lấy toàn bộ sản phẩm */
function get_products()
{
    return $_SESSION['product'];
}

/** Tìm một sản phẩm theo id, không có thì trả về null */
function find_product($id)
{
    return $_SESSION['product']['sanpham' . $id] ?? null;
}

/** Xóa toàn bộ sản phẩm */
function reset_products()
{
    $_SESSION['product'] = array();
}

/**
 * Kiểm tra dữ liệu, trả về chuỗi lỗi (rỗng nếu hợp lệ).
 * $checkDuplicate = true khi thêm mới (báo lỗi nếu trùng ID), false khi sửa.
 */
function validate_product($id, $name, $img, $price, $checkDuplicate = true)
{
    if ($id === '' || $name === '' || $img === '' || $price === '') {
        return 'Vui lòng nhập đầy đủ id, name, img và price.';
    }
    if (!is_numeric($price) || $price < 0) {
        return 'Price phải là số và không âm.';
    }
    if ($checkDuplicate && find_product($id) !== null) {
        return 'ID ' . $id . ' đã tồn tại, hãy nhập ID khác.';
    }
    return '';
}

/** Thêm mới hoặc ghi đè sản phẩm (key ngoài là sanpham + id) */
function save_product($id, $name, $img, $price)
{
    $_SESSION['product']['sanpham' . $id] = array(
        'id'    => $id,
        'name'  => $name,
        'price' => (float)$price,
        'image' => $img
    );
}

/** Xóa một sản phẩm theo id */
function delete_product($id)
{
    unset($_SESSION['product']['sanpham' . $id]);
}