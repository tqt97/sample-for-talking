<?php

declare(strict_types=1);

/**
 * LEVEL 0 - AFTER: Refactor nền tảng bằng OOP và một số nguyên tắc SOLID.
 *
 * Mục tiêu:
 * - Dùng object để mô hình hóa Product, CartItem, ShoppingCart và OrderSummary.
 * - Đóng gói dữ liệu hợp lệ ngay trong constructor.
 * - Tách trách nhiệm tính tiền, thanh toán và in hóa đơn.
 * - Phụ thuộc qua constructor để dễ thay thế và kiểm thử.
 *
 * Điểm đang làm tốt:
 * - Encapsulation: dữ liệu private/readonly và được kiểm tra khi khởi tạo.
 * - Abstraction: Product định nghĩa hành vi deliveryFee() chung.
 * - Inheritance: PhysicalProduct và DigitalProduct kế thừa Product.
 * - Polymorphism: CartItem gọi deliveryFee() mà không cần biết loại Product cụ thể.
 * - SRP: mỗi class có một lý do thay đổi tương đối rõ ràng.
 * - DI: CheckoutService nhận dependency từ bên ngoài thay vì tự new bên trong.
 *
 * Giới hạn còn lại:
 * - Chính sách giảm giá vẫn nằm trong OrderCalculator dưới dạng match.
 * - CashPayment vẫn là implementation cụ thể, chưa có interface chung.
 * - Số lượng class tăng, không phù hợp nếu bài toán chỉ là script rất nhỏ.
 *
 * Kết luận:
 * - Đây là bước refactor hợp lý khi domain bắt đầu có nhiều quy tắc và cần test độc lập.
 * - Không cần ép mọi đoạn code nhỏ thành nhiều class nếu chưa có nhu cầu thay đổi.
 */

/**
 * Lớp trừu tượng đại diện cho một sản phẩm trong hệ thống.
 *
 * Sản phẩm nào cũng có tên, giá và khả năng tính phí giao hàng.
 * Cách tính phí giao hàng được giao cho từng class con triển khai.
 */
abstract class Product
{
    public function __construct(
        private readonly string $name,
        private readonly int $price,
    ) {
        // Bảo vệ invariant: sản phẩm hợp lệ không được có giá âm.
        if ($price < 0) {
            throw new InvalidArgumentException('Price must be non-negative');
        }
    }

    /** Lấy tên sản phẩm nhưng không cho bên ngoài sửa trực tiếp. */
    public function name(): string
    {
        return $this->name;
    }

    /** Lấy giá sản phẩm đã được đảm bảo hợp lệ từ constructor. */
    public function price(): int
    {
        return $this->price;
    }

    /**
     * Mỗi loại sản phẩm tự quyết định cách tính phí giao hàng.
     * Đây là abstraction giúp code gọi không cần if theo loại sản phẩm.
     */
    abstract public function deliveryFee(int $quantity): int;
}

/** Sản phẩm vật lý có phí giao hàng theo số lượng. */
final class PhysicalProduct extends Product
{
    public function deliveryFee(int $quantity): int
    {
        return 30_000 * $quantity;
    }
}

/** Sản phẩm số không cần vận chuyển nên phí giao hàng bằng 0. */
final class DigitalProduct extends Product
{
    public function deliveryFee(int $quantity): int
    {
        return 0;
    }
}

/**
 * Đại diện cho một dòng hàng trong giỏ.
 * Kết hợp Product và quantity thành một object có hành vi tính tiền riêng.
 */
final class CartItem
{
    public function __construct(
        private readonly Product $product,
        private readonly int $quantity,
    ) {
        // Bảo vệ invariant: một dòng hàng phải có số lượng lớn hơn 0.
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Quantity must be greater than zero');
        }
    }

    /** Tính thành tiền của dòng hàng hiện tại. */
    public function lineTotal(): int
    {
        return $this->product->price() * $this->quantity;
    }

    /**
     * Ủy quyền việc tính phí giao hàng cho Product.
     * Đây là polymorphism: không cần kiểm tra PhysicalProduct hay DigitalProduct.
     */
    public function deliveryFee(): int
    {
        return $this->product->deliveryFee($this->quantity);
    }
}

/** Quản lý tập hợp các CartItem trong giỏ hàng. */
final class ShoppingCart
{
    /** @var CartItem[] Danh sách item được đóng gói bên trong giỏ hàng. */
    private array $items = [];

    /** Thêm một item hợp lệ vào giỏ hàng. */
    public function add(CartItem $item): void
    {
        $this->items[] = $item;
    }

    /** @return CartItem[] Trả về danh sách item để phục vụ tính toán. */
    public function items(): array
    {
        return $this->items;
    }
}

/** Value Object chứa kết quả tính toán của một đơn hàng. */
final readonly class OrderSummary
{
    public function __construct(
        public int $subtotal,
        public int $deliveryFee,
        public int $discount,
        public int $total,
    ) {}
}

/** Chịu trách nhiệm duy nhất về việc tính toán số tiền của đơn hàng. */
final class OrderCalculator
{
    public function calculate(ShoppingCart $cart, string $customerType): OrderSummary
    {
        $subtotal = 0;
        $deliveryFee = 0;

        // Không cần biết loại sản phẩm cụ thể vì CartItem đã đóng gói hành vi.
        foreach ($cart->items() as $item) {
            $subtotal += $item->lineTotal();
            $deliveryFee += $item->deliveryFee();
        }

        // Chính sách giảm giá vẫn còn nằm trong Calculator.
        // Đây là điểm mở để chuyển sang Strategy ở Level 2.
        $discountRate = match ($customerType) {
            'member' => 0.10,
            'vip' => 0.20,
            default => 0,
        };
        $discount = (int) ($subtotal * $discountRate);

        return new OrderSummary(
            subtotal: $subtotal,
            deliveryFee: $deliveryFee,
            discount: $discount,
            total: $subtotal + $deliveryFee - $discount,
        );
    }
}

/** Thanh toán tiền mặt ở phiên bản đơn giản ban đầu. */
final class CashPayment
{
    public function pay(int $amount): void
    {
        echo "Collect cash: " . number_format($amount) . " VND\n";
    }
}

/** Chịu trách nhiệm trình bày kết quả đơn hàng ra màn hình. */
final class ReceiptPrinter
{
    public function print(OrderSummary $summary): void
    {
        echo "Subtotal: " . number_format($summary->subtotal) . " VND\n";
        echo "Delivery: " . number_format($summary->deliveryFee) . " VND\n";
        echo "Discount: " . number_format($summary->discount) . " VND\n";
        echo "Total: " . number_format($summary->total) . " VND\n";
    }
}

/**
 * Điều phối use case checkout.
 * Service không tự tạo dependency, các object được inject qua constructor.
 */
final readonly class CheckoutService
{
    public function __construct(
        private OrderCalculator $calculator,
        private CashPayment $payment,
        private ReceiptPrinter $printer,
    ) {}

    /** Thực hiện tuần tự: tính tiền -> thanh toán -> in hóa đơn. */
    public function checkout(ShoppingCart $cart, string $customerType): void
    {
        $summary = $this->calculator->calculate($cart, $customerType);
        $this->payment->pay($summary->total);
        $this->printer->print($summary);
    }
}

// Composition root: nơi lắp ráp object cho chương trình chạy.
$cart = new ShoppingCart();
$cart->add(new CartItem(new PhysicalProduct('Clean Code', 300_000), 1));
$cart->add(new CartItem(new DigitalProduct('PHP OOP Ebook', 150_000), 2));

$service = new CheckoutService(new OrderCalculator(), new CashPayment(), new ReceiptPrinter());
$service->checkout($cart, $argv[1] ?? 'regular');
