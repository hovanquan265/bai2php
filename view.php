<?php
/** @var array  $product  Danh sách sản phẩm */
/** @var string $error    Thông báo lỗi */
/** @var bool   $editing  Đang ở chế độ sửa hay không */
/** @var array  $form     Giá trị hiện tại của các ô nhập */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý sản phẩm</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2><?php echo $editing ? 'Sửa sản phẩm' : 'Thêm sản phẩm'; ?></h2>

    <form method="post" action="">
        <?php if ($error !== '') { ?>
            <div class="error"><?php echo e($error); ?></div>
        <?php } ?>

        <input type="hidden" name="action" value="<?php echo $editing ? 'update' : 'add'; ?>">

        <div class="field">
            <label for="id">ID<?php echo $editing ? ' (không thể đổi)' : ''; ?></label>
            <input type="text" id="id" name="id" value="<?php echo e($form['id']); ?>" <?php echo $editing ? 'readonly class="readonly"' : ''; ?>>
        </div>
        <div class="field">
            <label for="name">Tên sản phẩm (name)</label>
            <input type="text" id="name" name="name" value="<?php echo e($form['name']); ?>">
        </div>
        <div class="field">
            <label for="img">Link ảnh (img)</label>
            <input type="text" id="img" name="img" value="<?php echo e($form['img']); ?>">
        </div>
        <div class="field">
            <label for="price">Giá (price)</label>
            <input type="text" id="price" name="price" value="<?php echo e($form['price']); ?>">
        </div>

        <button type="submit" class="btn"><?php echo $editing ? 'Cập nhật' : 'Thêm'; ?></button>
        <?php if ($editing) { ?>
            <a href="<?php echo e($_SERVER['PHP_SELF']); ?>" class="cancel">Hủy</a>
        <?php } ?>
        <a href="?reset=1" class="reset" onclick="return confirm('Xóa toàn bộ sản phẩm đã nhập?')">Xóa tất cả</a>
    </form>

    <h3>Danh sách sản phẩm (<?php echo count($product); ?>)</h3>

    <?php if (empty($product)) { ?>
        <p>Chưa có sản phẩm nào.</p>
    <?php } else { ?>
        <div class="grid">
            <?php foreach ($product as $item) { ?>
                <div class="card">
                    <img src="<?php echo e($item['image']); ?>" alt="<?php echo e($item['name']); ?>">
                    <div class="name"><?php echo e($item['name']); ?></div>
                    <span class="price"><?php echo number_format($item['price'], 0, ',', '.'); ?>đ</span>

                    <div class="actions">
                        <a href="?edit=<?php echo urlencode($item['id']); ?>" class="btn-edit">Sửa</a>
                        <form method="post" action="" onsubmit="return confirm('Xóa sản phẩm này?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo e($item['id']); ?>">
                            <button type="submit" class="btn-delete">Xóa</button>
                        </form>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</div>
</body>
</html>