<?php

declare(strict_types=1);

/**
 * LEVEL 1 - AFTER: Factory quản lý việc tạo Payment object.
 *
 * Mục tiêu:
 * - Chuẩn hóa contract bằng PaymentMethod.
 * - Di chuyển logic lựa chọn class ra khỏi CheckoutService.
 * - Gom nơi khởi tạo các Payment vào PaymentMethodFactory.
 *
 * Điểm đang làm tốt:
 * - CheckoutService tập trung vào use case checkout.
 * - Factory là nơi duy nhất biết chuỗi nào ánh xạ tới class nào.
 * - Return type PaymentMethod đảm bảo object tạo ra có method pay().
 * - Dễ test Factory và CheckoutService độc lập hơn.
 *
 * Chi phí/nhược điểm:
 * - Số lượng class và abstraction tăng.
 * - Factory vẫn phải sửa khi thêm loại payment mới; Factory không xóa hoàn toàn conditional.
 * - Nếu chỉ có một implementation cố định thì Factory có thể là over-engineering.
 *
 * Khi nên dùng:
 * - Việc tạo object có nhiều nhánh, cấu hình hoặc dependency.
 * - Caller không nên biết concrete class.
 * - Muốn gom quy tắc khởi tạo về một nơi.
 */

/** Contract chung mà mọi phương thức thanh toán phải tuân theo. */
interface PaymentMethod
{
    /** Thực hiện thanh toán cho số tiền được truyền vào. */
    public function pay(int $amount): void;
}

/** Implementation thanh toán bằng tiền mặt. */
final class CashPayment implements PaymentMethod
{
    public function pay(int $amount): void
    {
        echo "Collect cash: " . number_format($amount) . " VND\n";
    }
}

/** Implementation thanh toán bằng chuyển khoản ngân hàng. */
final class BankTransferPayment implements PaymentMethod
{
    public function pay(int $amount): void
    {
        echo "Create bank transfer: " . number_format($amount) . " VND\n";
    }
}

/** Implementation thanh toán bằng thẻ tín dụng. */
final class CreditCardPayment implements PaymentMethod
{
    public function pay(int $amount): void
    {
        echo "Charge credit card: " . number_format($amount) . " VND\n";
    }
}

/**
 * Factory chịu trách nhiệm ánh xạ loại payment sang concrete class.
 * Caller chỉ nhận về PaymentMethod và không cần biết class cụ thể.
 */
final class PaymentMethodFactory
{
    public function create(string $type): PaymentMethod
    {
        // Conditional không biến mất; nó được đặt đúng nơi chịu trách nhiệm tạo object.
        return match ($type) {
            'cash' => new CashPayment(),
            'bank_transfer' => new BankTransferPayment(),
            'credit_card' => new CreditCardPayment(),
            default => throw new InvalidArgumentException("Unsupported payment: {$type}"),
        };
    }
}

/** Service chỉ điều phối checkout, không còn biết cách new từng Payment class. */
final readonly class CheckoutService
{
    public function __construct(private PaymentMethodFactory $factory) {}

    public function checkout(int $amount, string $paymentType): void
    {
        // Nhờ Factory tạo implementation phù hợp.
        $payment = $this->factory->create($paymentType);

        // CheckoutService làm việc qua contract PaymentMethod.
        $payment->pay($amount);
    }
}

// Composition root: lắp ráp Factory và Service tại điểm khởi động chương trình.
(new CheckoutService(new PaymentMethodFactory()))
    ->checkout(600_000, $argv[1] ?? 'cash');
