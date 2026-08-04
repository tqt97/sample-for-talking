<?php

declare(strict_types=1);

/**
 * LEVEL 0 - BEFORE: Xử lý giỏ hàng theo phong cách procedural/all-in-one.
 *
 * Chức năng của file:
 * - Khởi tạo danh sách sản phẩm bằng mảng.
 * - Kiểm tra dữ liệu đầu vào.
 * - Tính tạm tính, phí giao hàng và giảm giá.
 * - Chọn phương thức thanh toán.
 * - In kết quả đơn hàng ra màn hình.
 *
 * Code hiện tại có sai không?
 * - Không sai về mặt nghiệp vụ trong phạm vi ví dụ nhỏ.
 * - Code ngắn, chạy trực tiếp và phù hợp cho prototype hoặc script dùng một lần.
 * - Vấn đề xuất hiện khi nghiệp vụ tăng: nhiều loại sản phẩm, nhiều chính sách giảm giá,
 *   nhiều phương thức thanh toán hoặc cần unit test từng phần độc lập.
 *
 * Ưu điểm:
 * - Dễ đọc theo thứ tự từ trên xuống dưới.
 * - Ít class, ít file và ít abstraction.
 * - Phù hợp khi yêu cầu rất nhỏ, ổn định và ít thay đổi.
 *
 * Nhược điểm:
 * - Dữ liệu sản phẩm chỉ là mảng nên dễ sai key hoặc sai kiểu dữ liệu.
 * - Nhiều trách nhiệm nằm chung trong một file.
 * - Khó tái sử dụng, khó test riêng và khó mở rộng mà không sửa code cũ.
 * - Các nhánh if/elseif sẽ tăng theo số loại sản phẩm, khách hàng và thanh toán.
 */

// Danh sách sản phẩm được biểu diễn bằng mảng thuần.
// Cách này nhanh nhưng không bảo vệ được cấu trúc và kiểu dữ liệu của từng phần tử.
$products = [
    ['name' => 'Clean Code', 'price' => 300_000, 'quantity' => 1, 'type' => 'physical'],
    ['name' => 'PHP OOP Ebook', 'price' => 150_000, 'quantity' => 2, 'type' => 'digital'],
];

// Nhận loại khách hàng và phương thức thanh toán từ command line.
// Giá trị mặc định giúp file có thể chạy ngay mà không cần truyền tham số.
$customerType = $argv[1] ?? 'regular';
$paymentType = $argv[2] ?? 'cash';

// Hai biến dùng để cộng dồn tiền hàng và phí giao hàng.
$subtotal = 0;
$deliveryFee = 0;

foreach ($products as $product) {
    // Kiểm tra dữ liệu ngay trước khi tính toán.
    // Validation này đúng nhưng đang bị trộn cùng logic tính tiền và giao hàng.
    if ($product['price'] < 0 || $product['quantity'] <= 0) {
        throw new InvalidArgumentException('Invalid product data');
    }

    // Tính thành tiền của từng dòng sản phẩm rồi cộng vào tạm tính.
    $subtotal += $product['price'] * $product['quantity'];

    // Chỉ sản phẩm vật lý mới có phí giao hàng.
    // Khi có thêm nhiều loại sản phẩm, nhánh điều kiện này sẽ tiếp tục tăng.
    if ($product['type'] === 'physical') {
        $deliveryFee += 30_000 * $product['quantity'];
    }
}

// Tính giảm giá dựa trên loại khách hàng.
// Logic đang đúng, nhưng mỗi loại khách hàng mới đều buộc phải sửa khối if/elseif này.
$discount = 0;
if ($customerType === 'member') {
    $discount = $subtotal * 0.10;
} elseif ($customerType === 'vip') {
    $discount = $subtotal * 0.20;
}

// Tổng tiền cuối cùng = tiền hàng + phí giao hàng - giảm giá.
$total = $subtotal + $deliveryFee - $discount;

// Chọn cách thanh toán bằng điều kiện.
// Với hai lựa chọn, cách này vẫn đơn giản và hợp lý.
// Khi số phương thức tăng hoặc mỗi phương thức cần cấu hình riêng, đoạn này sẽ khó bảo trì.
if ($paymentType === 'cash') {
    echo "Collect cash: " . number_format($total) . " VND\n";
} elseif ($paymentType === 'bank_transfer') {
    echo "Create bank transfer request: " . number_format($total) . " VND\n";
} else {
    throw new InvalidArgumentException('Unsupported payment type');
}

// In hóa đơn trực tiếp ra màn hình.
// Việc output nằm chung với tính toán khiến code khó thay đổi sang JSON, HTML hoặc lưu database.
echo "Subtotal: " . number_format($subtotal) . " VND\n";
echo "Delivery: " . number_format($deliveryFee) . " VND\n";
echo "Discount: " . number_format($discount) . " VND\n";
echo "Total: " . number_format($total) . " VND\n";
