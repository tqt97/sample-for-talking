<?php

declare(strict_types=1);

/**
 * LEVEL 2 - AFTER: Strategy đóng gói các thuật toán giảm giá có thể thay thế.
 *
 * Mục tiêu:
 * - Mỗi chính sách giảm giá trở thành một class riêng.
 * - OrderCalculator chỉ sử dụng contract DiscountStrategy.
 * - Có thể thay đổi thuật toán bằng cách inject object khác tại runtime.
 *
 * Điểm đang làm tốt:
 * - Mỗi Strategy có một trách nhiệm và test độc lập được.
 * - OrderCalculator đóng với thay đổi công thức cụ thể, mở để nhận strategy mới.
 * - Polymorphism thay thế conditional trong Calculator.
 * - Dependency được truyền qua constructor, phù hợp DIP.
 *
 * Chi phí/nhược điểm:
 * - Nhiều class hơn so với một khối if/elseif ngắn.
 * - Cần một nơi lựa chọn Strategy; ví dụ này dùng Factory.
 * - Không nên tạo Strategy nếu thuật toán không thay đổi hoặc chỉ có một lựa chọn.
 *
 * Lưu ý thiết kế:
 * - Factory giải quyết việc tạo/chọn object.
 * - Strategy giải quyết việc thay đổi hành vi/thuật toán.
 * - Hai pattern có thể phối hợp nhưng không thay thế nhau.
 */

/** Contract chung cho mọi thuật toán giảm giá. */
interface DiscountStrategy
{
    /** Tính số tiền được giảm dựa trên subtotal. */
    public function discountFor(int $subtotal): int;

    /** Trả về tên chính sách để hiển thị hoặc phục vụ log. */
    public function name(): string;
}

/** Chính sách không áp dụng giảm giá. */
final class NoDiscount implements DiscountStrategy
{
    public function discountFor(int $subtotal): int
    {
        return 0;
    }

    public function name(): string
    {
        return 'No discount';
    }
}

/** Chính sách thành viên: giảm 10% subtotal. */
final class MemberDiscount implements DiscountStrategy
{
    public function discountFor(int $subtotal): int
    {
        return (int) ($subtotal * 0.10);
    }

    public function name(): string
    {
        return 'Member 10%';
    }
}

/** Chính sách VIP: giảm 20% subtotal. */
final class VipDiscount implements DiscountStrategy
{
    public function discountFor(int $subtotal): int
    {
        return (int) ($subtotal * 0.20);
    }

    public function name(): string
    {
        return 'VIP 20%';
    }
}

/** Chính sách sinh viên: giảm 15% nhưng không vượt quá 100.000 VND. */
final class StudentDiscount implements DiscountStrategy
{
    public function discountFor(int $subtotal): int
    {
        return min((int) ($subtotal * 0.15), 100_000);
    }

    public function name(): string
    {
        return 'Student 15%, max 100,000';
    }
}

/**
 * Context của Strategy pattern.
 * Calculator không biết công thức cụ thể, chỉ gọi DiscountStrategy đã được inject.
 */
final readonly class OrderCalculator
{
    public function __construct(private DiscountStrategy $discountStrategy) {}

    /** Tính tổng tiền sau khi áp dụng strategy hiện tại. */
    public function calculate(int $subtotal): int
    {
        $discount = $this->discountStrategy->discountFor($subtotal);

        return max(0, $subtotal - $discount);
    }
}

/**
 * Factory lựa chọn Strategy từ customer type.
 * Đây là nơi chuyển input dạng chuỗi thành object có hành vi cụ thể.
 */
final class DiscountStrategyFactory
{
    public function create(string $customerType): DiscountStrategy
    {
        return match ($customerType) {
            'member' => new MemberDiscount(),
            'vip' => new VipDiscount(),
            'student' => new StudentDiscount(),
            default => new NoDiscount(),
        };
    }
}

// Composition root: chọn strategy từ input rồi inject vào Calculator.
$subtotal = 600_000;
$customerType = $argv[1] ?? 'regular';
$strategy = (new DiscountStrategyFactory())->create($customerType);
$total = (new OrderCalculator($strategy))->calculate($subtotal);

echo "Strategy: {$strategy->name()}\n";
echo "Total after discount: " . number_format($total) . " VND\n";
