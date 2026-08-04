<?php

declare(strict_types=1);

/**
 * LEVEL 1 - BEFORE: CheckoutService tự lựa chọn và khởi tạo Payment object.
 *
 * Chức năng:
 * - Nhận số tiền và tên phương thức thanh toán.
 * - Dùng if/elseif để tạo class thanh toán tương ứng.
 * - Gọi pay() để thực hiện thanh toán.
 *
 * Code hiện tại có sai không?
 * - Không sai. Với 2-3 phương thức đơn giản, if/elseif vẫn dễ hiểu và đủ dùng.
 * - Tất cả class đều có cùng method pay(), nhưng chưa có interface đảm bảo contract.
 *
 * Ưu điểm:
 * - Luồng tạo object hiển thị rõ ngay trong CheckoutService.
 * - Không cần thêm Factory khi số biến thể còn ít.
 * - Dễ debug cho người mới học.
 *
 * Nhược điểm:
 * - CheckoutService vừa điều phối checkout vừa chịu trách nhiệm tạo object.
 * - Mỗi phương thức thanh toán mới đều phải sửa CheckoutService.
 * - Vi phạm OCP ở mức độ ngày càng rõ khi nhánh tăng.
 * - Không có interface chung nên PHP không đảm bảo mọi Payment đều có pay().
 */

/** Service điều phối thanh toán nhưng hiện đang kiêm luôn việc khởi tạo object. */
final class CheckoutService
{
    /**
     * Chọn Payment class dựa trên chuỗi đầu vào rồi thực hiện thanh toán.
     * Đây chính là điểm sẽ được tách sang Factory ở phiên bản after.
     */
    public function checkout(int $amount, string $paymentType): void
    {
        // Khi thêm payment mới, developer phải sửa trực tiếp chuỗi điều kiện này.
        if ($paymentType === 'cash') {
            $payment = new CashPayment();
        } elseif ($paymentType === 'bank_transfer') {
            $payment = new BankTransferPayment();
        } elseif ($paymentType === 'credit_card') {
            $payment = new CreditCardPayment();
        } else {
            throw new InvalidArgumentException("Unsupported payment: {$paymentType}");
        }

        // Các class hiện có cùng method pay(), nhưng chưa được ràng buộc bằng interface.
        $payment->pay($amount);
    }
}

/** Thanh toán bằng tiền mặt. */
final class CashPayment
{
    public function pay(int $amount): void
    {
        echo "Collect cash: " . number_format($amount) . " VND\n";
    }
}

/** Thanh toán bằng chuyển khoản ngân hàng. */
final class BankTransferPayment
{
    public function pay(int $amount): void
    {
        echo "Create bank transfer: " . number_format($amount) . " VND\n";
    }
}

/** Thanh toán bằng thẻ tín dụng. */
final class CreditCardPayment
{
    public function pay(int $amount): void
    {
        echo "Charge credit card: " . number_format($amount) . " VND\n";
    }
}

// Chạy thử từ CLI. Ví dụ: php main.php credit_card
(new CheckoutService())->checkout(600_000, $argv[1] ?? 'cash');
