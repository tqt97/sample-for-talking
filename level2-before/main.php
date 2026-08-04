<?php

declare(strict_types=1);

/**
 * LEVEL 2 - BEFORE: Nhiều thuật toán giảm giá nằm chung trong OrderCalculator.
 *
 * Chức năng:
 * - Chọn công thức giảm giá theo loại khách hàng.
 * - Cộng thêm ưu đãi coupon nếu có.
 * - Đảm bảo tổng tiền sau giảm không nhỏ hơn 0.
 *
 * Code hiện tại có sai không?
 * - Không sai và khá dễ hiểu khi chỉ có vài chính sách đơn giản.
 * - max(0, ...) là một guard hợp lý để tránh tổng tiền âm.
 * - Vấn đề là OrderCalculator biết quá nhiều chi tiết của từng thuật toán.
 *
 * Ưu điểm:
 * - Toàn bộ công thức nằm một chỗ, dễ theo dõi trong bài toán nhỏ.
 * - Không cần tạo nhiều class cho các rule ngắn.
 * - Dễ chạy và debug tuần tự.
 *
 * Nhược điểm:
 * - Mỗi chính sách mới đều sửa cùng một method.
 * - Method ngày càng dài và có nhiều lý do thay đổi.
 * - Khó test riêng từng thuật toán.
 * - Khó thay đổi chính sách tại runtime bằng object cấu hình sẵn.
 * - Coupon đang là một chiều thay đổi khác, dễ làm conditional phức tạp hơn nữa.
 */

/** Calculator vừa điều phối vừa chứa toàn bộ chi tiết của các thuật toán giảm giá. */
final class OrderCalculator
{
    /**
     * Tính tổng tiền sau giảm theo loại khách hàng và coupon.
     *
     * @param int $subtotal Tổng tiền trước giảm giá.
     * @param string $customerType Loại khách hàng cần áp dụng chính sách.
     * @param string|null $coupon Mã giảm giá tùy chọn.
     */
    public function calculate(int $subtotal, string $customerType, ?string $coupon): int
    {
        // Mỗi customer type mới sẽ tạo thêm một nhánh và một công thức mới.
        if ($customerType === 'regular') {
            $discount = 0;
        } elseif ($customerType === 'member') {
            $discount = (int) ($subtotal * 0.10);
        } elseif ($customerType === 'vip') {
            $discount = (int) ($subtotal * 0.20);
        } elseif ($customerType === 'student') {
            // Sinh viên được giảm 15%, nhưng tối đa 100.000 VND.
            $discount = min((int) ($subtotal * 0.15), 100_000);
        } else {
            throw new InvalidArgumentException('Unsupported customer type');
        }

        // Coupon là một rule khác đang được nối thêm vào cùng method.
        // Nếu có nhiều coupon và điều kiện kết hợp, method sẽ phình to nhanh chóng.
        if ($coupon === 'SALE50') {
            $discount += 50_000;
        }

        // Không cho phép tổng tiền sau giảm nhỏ hơn 0.
        return max(0, $subtotal - $discount);
    }
}

// Dữ liệu đầu vào dùng để demo từ command line.
$subtotal = 600_000;
$customerType = $argv[1] ?? 'regular';
$coupon = $argv[2] ?? null;

// Calculator tự chọn thuật toán bên trong dựa trên chuỗi customerType.
$total = (new OrderCalculator())->calculate($subtotal, $customerType, $coupon);

echo "Customer: {$customerType}\n";
echo "Total after discount: " . number_format($total) . " VND\n";
