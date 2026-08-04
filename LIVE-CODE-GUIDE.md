# LIVE CODE: Từ OOP, SOLID đến Factory và Strategy

> **Case study xuyên suốt:** Giỏ hàng, thanh toán và chính sách giảm giá  
> **Ngôn ngữ:** PHP 8.1+  
> **Đối tượng:** Developer mới học OOP/Design Pattern hoặc developer cần hệ thống hóa kiến thức  
> **Thời lượng đề xuất:** 75-90 phút

---

## 1. Mục tiêu buổi live code

Sau buổi này, thành viên có thể:

1. Nhìn một đoạn code procedural và chỉ ra khi nào nó vẫn đủ tốt.
2. Giải thích bốn tính chất cơ bản của OOP bằng code thực tế.
3. Hiểu SOLID là nhóm nguyên tắc định hướng thiết kế, không phải luật bắt buộc.
4. Nhận biết dấu hiệu nên tách logic tạo object bằng Factory.
5. Nhận biết dấu hiệu nên đóng gói thuật toán thay đổi bằng Strategy.
6. Phân biệt rõ:
   - **Factory:** tạo object nào?
   - **Strategy:** thực hiện hành vi bằng thuật toán nào?
7. Tránh over-engineering: không áp dụng pattern chỉ để code trông “cao cấp”.

## 2. Thông điệp mở đầu

### Gợi ý lời nói

> Hôm nay chúng ta không bắt đầu bằng định nghĩa pattern. Chúng ta bắt đầu bằng một đoạn code chạy đúng. Sau đó, mỗi khi yêu cầu thay đổi làm code khó chịu hơn, chúng ta mới bổ sung kỹ thuật thiết kế tương ứng.

> Code before không phải code rác. Nó đang giải quyết đúng bài toán ở một quy mô nhất định. Refactor chỉ có ý nghĩa khi chi phí thay đổi, kiểm thử hoặc bảo trì đã lớn hơn chi phí abstraction.

### Ba câu hỏi mở đầu

1. Code chạy đúng có đồng nghĩa với thiết kế tốt không?
2. Nhiều class hơn có chắc chắn tốt hơn không?
3. Khi nào một khối `if/elseif` là bình thường, khi nào nó trở thành dấu hiệu thiết kế?

---

## 3. Bản đồ quá trình

| Level | Hiện trạng | Vấn đề phát sinh | Kỹ thuật áp dụng |
|---|---|---|---|
| Level 0 Before | Procedural/all-in-one | Dữ liệu mảng, nhiều trách nhiệm, khó test riêng | Chưa áp dụng pattern |
| Level 0 After | Object hóa domain | Tách dữ liệu và hành vi, inject dependency | OOP + SOLID nền tảng |
| Level 1 Before | Service tự `new` payment bằng `if/elseif` | Caller biết quá nhiều concrete class | Dấu hiệu cần Factory |
| Level 1 After | Factory tạo payment | Gom logic khởi tạo về một nơi | Factory Pattern |
| Level 2 Before | Calculator chứa nhiều thuật toán giảm giá | Conditional tăng, khó test từng rule | Dấu hiệu cần Strategy |
| Level 2 After | Mỗi thuật toán là một Strategy | Thay đổi hành vi qua object | Strategy Pattern |

---

# PHẦN I - LEVEL 0: TỪ PROCEDURAL ĐẾN OOP + SOLID

## 4. Level 0 Before - Code đang làm gì?

Code đầu tiên xử lý toàn bộ use case trong một file:

- Khởi tạo sản phẩm.
- Validate dữ liệu.
- Tính tiền hàng.
- Tính phí giao hàng.
- Tính giảm giá.
- Chọn phương thức thanh toán.
- In hóa đơn.

### Đánh giá tính đúng/sai

**Đúng:**

- Kết quả nghiệp vụ đúng với yêu cầu hiện tại.
- Có validation giá và số lượng.
- Có xử lý payment không hỗ trợ.
- Dễ chạy, dễ đọc theo thứ tự.

**Chưa tốt khi hệ thống lớn lên:**

- Mảng không bảo vệ key và kiểu dữ liệu.
- Một file có quá nhiều lý do thay đổi.
- Logic sản phẩm, giảm giá, thanh toán và output dính nhau.
- Khó unit test từng phần.
- Thêm loại mới thường phải sửa các conditional có sẵn.

### Khi nào vẫn nên giữ kiểu code này?

- Script dùng một lần.
- Prototype để kiểm chứng nghiệp vụ.
- Công cụ nội bộ cực nhỏ.
- Yêu cầu ổn định và gần như không mở rộng.

### Gợi ý live code

1. Chạy file để chứng minh code before hoạt động.
2. Thêm một sản phẩm vật lý và quan sát kết quả.
3. Cố tình sửa key `quantity` thành `qty` để chỉ ra nhược điểm của array.
4. Đặt câu hỏi: “Nếu thêm sản phẩm subscription thì sửa ở đâu?”

### Source hoàn chỉnh

```php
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
```

### Lệnh chạy

```bash
php level0-before/main.php regular cash
php level0-before/main.php member cash
php level0-before/main.php vip bank_transfer
```

### Điểm chốt

> Procedural không xấu. Vấn đề là khi một thay đổi nhỏ buộc chúng ta chạm vào nhiều logic không liên quan, hoặc một file có quá nhiều lý do thay đổi.

---

## 5. Bốn tính chất OOP trong case giỏ hàng

### 5.1 Encapsulation - Đóng gói

**Ý nghĩa:** Dữ liệu và quy tắc bảo vệ dữ liệu nằm chung trong object.

Trong ví dụ:

- `Product::$price` là `private readonly`.
- Constructor không cho phép giá âm.
- `CartItem` không cho phép số lượng nhỏ hơn hoặc bằng 0.

### Gợi ý lời nói

> Encapsulation không chỉ là đổi property thành private. Phần quan trọng là object tự bảo vệ trạng thái hợp lệ của nó.

### 5.2 Abstraction - Trừu tượng hóa

`Product` định nghĩa điều mọi sản phẩm phải cung cấp:

```php
abstract public function deliveryFee(int $quantity): int;
```

Caller chỉ cần biết “sản phẩm tính được phí giao hàng”, không cần biết chi tiết công thức.

### 5.3 Inheritance - Kế thừa

- `PhysicalProduct extends Product`
- `DigitalProduct extends Product`

Class con nhận đặc điểm chung từ `Product` và tự triển khai phần khác biệt.

### Lưu ý

> Kế thừa là một công cụ, không phải mục tiêu. Nếu quan hệ không thật sự là “is-a”, ưu tiên composition.

### 5.4 Polymorphism - Đa hình

`CartItem` gọi:

```php
$this->product->deliveryFee($this->quantity);
```

Không cần:

```php
if ($type === 'physical') { ... }
```

Cùng một lời gọi method nhưng hành vi khác nhau tùy object thực tế.

### Câu hỏi tương tác

1. `PhysicalProduct` có phải là một `Product` không?
2. Vì sao validation nên nằm trong constructor?
3. Nếu thêm `SubscriptionProduct`, caller có cần sửa không?
4. Polymorphism đã thay thế conditional nào trong code before?

---

## 6. SOLID trong Level 0 After

## S - Single Responsibility Principle

> Một module nên có một lý do chính để thay đổi.

- `OrderCalculator`: thay đổi khi công thức tính đơn hàng đổi.
- `ReceiptPrinter`: thay đổi khi cách trình bày hóa đơn đổi.
- `CashPayment`: thay đổi khi quy trình tiền mặt đổi.
- `CheckoutService`: thay đổi khi luồng checkout đổi.

**Hiểu sai thường gặp:** SRP không có nghĩa mỗi class chỉ được có một method.

## O - Open/Closed Principle

> Mở để mở rộng, đóng với việc sửa logic ổn định.

`Product` cho phép thêm loại sản phẩm bằng class mới. `CartItem` không cần sửa để hiểu class mới, miễn class đó tuân theo contract của `Product`.

**Lưu ý:** `OrderCalculator` vẫn phải sửa khi thêm loại giảm giá. Đây là “món nợ” có chủ ý để dẫn sang Strategy.

## L - Liskov Substitution Principle

> Object class con phải thay được class cha mà không phá kỳ vọng của caller.

`PhysicalProduct` và `DigitalProduct` đều phải trả về phí giao hàng hợp lệ, không được làm caller hỏng hoặc thay đổi ý nghĩa contract.

## I - Interface Segregation Principle

> Client không nên phụ thuộc vào method mà nó không dùng.

Ở Level 0 chưa cần interface lớn. Đây cũng là điểm cần nói: đừng tạo interface chỉ để “đủ SOLID”. Interface có giá trị khi có contract cần thay thế, kiểm thử hoặc nhiều implementation.

## D - Dependency Inversion Principle

> Module cấp cao nên phụ thuộc vào abstraction thay vì chi tiết cụ thể.

Level 0 After mới áp dụng DI qua constructor, nhưng `CheckoutService` vẫn phụ thuộc `CashPayment` cụ thể. Level 1 sẽ bổ sung `PaymentMethod` để tiến gần DIP hơn.

### Phân biệt DI và DIP

- **DI:** cách truyền dependency từ bên ngoài.
- **DIP:** nguyên tắc phụ thuộc vào abstraction.
- Có thể dùng constructor injection nhưng vẫn phụ thuộc concrete class.

---

## 7. Level 0 After - Refactor OOP + SOLID

### Hiện trạng sau refactor

- Domain có tên rõ ràng thay vì array key rời rạc.
- Object tự bảo vệ invariant.
- Logic phí giao hàng được đa hình hóa.
- Tính tiền, thanh toán và in hóa đơn được tách.
- `CheckoutService` nhận dependency qua constructor.

### Ưu điểm

- Dễ đọc theo ngôn ngữ nghiệp vụ.
- Dễ test từng class.
- Hạn chế trạng thái không hợp lệ.
- Dễ thêm loại sản phẩm.
- Giảm conditional theo loại sản phẩm.

### Nhược điểm

- Nhiều class hơn.
- Cần hiểu quan hệ giữa object.
- Với script nhỏ, chi phí tổ chức có thể lớn hơn lợi ích.
- Giảm giá vẫn còn conditional trong `OrderCalculator`.

### Gợi ý live refactor

1. Tạo `Product` và chuyển `name`, `price` vào object.
2. Tạo `PhysicalProduct`, `DigitalProduct` để demo polymorphism.
3. Tạo `CartItem` và chuyển phép nhân giá × số lượng vào đây.
4. Tạo `ShoppingCart` để đóng gói collection.
5. Tách `OrderCalculator`, `CashPayment`, `ReceiptPrinter`.
6. Inject chúng vào `CheckoutService`.

### Source hoàn chỉnh

```php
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
```

### Lệnh chạy

```bash
php level0-after/main.php regular
php level0-after/main.php member
php level0-after/main.php vip
```

### Điểm chốt

> OOP tốt không nằm ở số lượng class. Nó nằm ở việc object có trách nhiệm rõ, bảo vệ trạng thái và cộng tác với nhau qua contract có ý nghĩa.

---

# PHẦN II - LEVEL 1: FACTORY PATTERN

## 8. Đặt vấn đề: thêm nhiều phương thức thanh toán

Yêu cầu mới:

- Cash.
- Bank transfer.
- Credit card.
- Sau này có thể có e-wallet, COD, installment.

Cách trực tiếp nhất là `if/elseif` và `new` concrete class ngay trong `CheckoutService`.

### Câu hỏi dẫn dắt

1. `CheckoutService` có cần biết tên mọi class thanh toán không?
2. Khi constructor của `CreditCardPayment` cần API key, logger, config thì code tạo object nằm ở đâu?
3. Nếu nhiều nơi cùng tạo payment, có bị lặp mapping không?

---

## 9. Level 1 Before - Conditional tạo object

### Đánh giá tính đúng/sai

**Đúng:**

- Với ba implementation đơn giản, code vẫn rõ.
- Nhìn vào service biết ngay type nào map với class nào.
- Chưa nhất thiết phải dùng pattern nếu không có dấu hiệu mở rộng.

**Vấn đề thiết kế:**

- Service vừa điều phối vừa khởi tạo dependency.
- Mỗi payment mới đều sửa service.
- Các class có `pay()` giống nhau nhưng không có contract chung.
- Logic mapping có thể bị lặp ở nơi khác.

### Source hoàn chỉnh

```php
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
```

### Lệnh chạy

```bash
php level1-before/main.php cash
php level1-before/main.php bank_transfer
php level1-before/main.php credit_card
```

### Điểm chốt

> Một khối `if/elseif` chưa đủ để kết luận cần Factory. Factory có giá trị khi trách nhiệm khởi tạo đã trở thành một vấn đề riêng.

---

## 10. Factory Pattern là gì?

### Định nghĩa gần gũi

Factory là object hoặc method chịu trách nhiệm tạo object phù hợp, thay vì để caller tự biết và tự `new` mọi concrete class.

### Factory giải quyết vấn đề gì?

- Gom logic tạo object.
- Ẩn concrete class khỏi caller.
- Chuẩn hóa object trả về bằng interface/base class.
- Quản lý dependency hoặc cấu hình phức tạp khi khởi tạo.

### Factory không giải quyết gì?

- Không tự động xóa mọi conditional.
- Không thay thế Strategy.
- Không làm nghiệp vụ tốt hơn nếu việc tạo object vốn rất đơn giản.
- Không đảm bảo OCP tuyệt đối; Factory thường vẫn sửa khi có type mới.

### Khi nên dùng

- Nhiều concrete implementation.
- Logic `new` có nhiều dependency hoặc config.
- Mapping type → class xuất hiện ở nhiều nơi.
- Caller chỉ nên làm việc qua abstraction.

### Khi không nên dùng

- Chỉ có một class duy nhất.
- Constructor đơn giản và không có khả năng thay đổi.
- Factory chỉ bọc một dòng `return new X()` mà không tạo giá trị.

---

## 11. Level 1 After - PaymentMethodFactory

### Quá trình refactor

1. Tạo `PaymentMethod`.
2. Cho mọi payment implement interface.
3. Tạo `PaymentMethodFactory::create()`.
4. Di chuyển mapping type → class vào Factory.
5. Inject Factory vào `CheckoutService`.

### Ưu điểm

- `CheckoutService` không còn biết concrete class.
- Mọi object trả về tuân theo `PaymentMethod`.
- Logic tạo object tập trung.
- Dễ thêm dependency vào từng implementation.
- Test trách nhiệm riêng biệt hơn.

### Nhược điểm

- Thêm một abstraction và một class.
- Factory vẫn có `match`.
- Thêm type mới vẫn phải sửa Factory trong phiên bản đơn giản này.
- Có nguy cơ tạo “God Factory” nếu gom mọi loại object vào một class.

### Source hoàn chỉnh

```php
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
```

### Lệnh chạy

```bash
php level1-after/main.php cash
php level1-after/main.php bank_transfer
php level1-after/main.php credit_card
```

### Câu hỏi tương tác

1. Conditional đã biến mất hoàn toàn chưa?
2. Tại sao chuyển conditional sang Factory vẫn có giá trị?
3. `PaymentMethod` đang hỗ trợ nguyên tắc SOLID nào?
4. Nếu `CreditCardPayment` cần `Logger`, nên truyền dependency ở đâu?
5. Có nên tạo Factory khi chỉ có `CashPayment` không?

### Điểm chốt

> Factory không làm mất logic lựa chọn. Factory đặt logic lựa chọn vào đúng nơi có trách nhiệm tạo object.

---

# PHẦN III - LEVEL 2: STRATEGY PATTERN

## 12. Đặt vấn đề: chính sách giảm giá thay đổi liên tục

Yêu cầu mới:

- Regular: không giảm.
- Member: giảm 10%.
- VIP: giảm 20%.
- Student: giảm 15%, tối đa 100.000 VND.
- Sau này: campaign, ngày sinh nhật, hạng thành viên, khu vực, sản phẩm.

Điểm khác với Factory:

- Chúng ta không chỉ quan tâm tạo class nào.
- Chúng ta cần thay đổi **thuật toán tính giảm giá**.

---

## 13. Level 2 Before - Thuật toán nằm trong conditional

### Đánh giá tính đúng/sai

**Đúng:**

- Các rule hiện tại được thể hiện trực tiếp.
- Dễ hiểu khi số rule ít.
- Có giới hạn giảm giá sinh viên.
- Có guard không để tổng tiền âm.

**Vấn đề khi mở rộng:**

- Calculator biết chi tiết mọi policy.
- Mỗi policy mới sửa cùng method.
- Test phải đi qua một method có nhiều nhánh.
- Coupon tạo thêm một trục thay đổi khác.
- Các combination có thể gây “conditional explosion”.

### Source hoàn chỉnh

```php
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
```

### Lệnh chạy

```bash
php level2-before/main.php regular
php level2-before/main.php member
php level2-before/main.php vip
php level2-before/main.php student SALE50
```

### Điểm chốt

> Strategy phù hợp khi phần khác biệt là hành vi hoặc thuật toán có thể thay thế, không chỉ là object cần khởi tạo.

---

## 14. Strategy Pattern là gì?

### Định nghĩa gần gũi

Strategy đóng gói từng thuật toán vào một object riêng, cho phép context sử dụng hoặc thay đổi thuật toán thông qua một contract chung.

### Các thành phần

- **Strategy interface:** `DiscountStrategy`.
- **Concrete strategies:** `NoDiscount`, `MemberDiscount`, `VipDiscount`, `StudentDiscount`.
- **Context:** `OrderCalculator`.
- **Selection mechanism:** `DiscountStrategyFactory` hoặc DI container/config.

### Strategy giải quyết vấn đề gì?

- Nhiều thuật toán cùng mục đích nhưng công thức khác nhau.
- Conditional thay đổi theo policy.
- Cần test độc lập từng rule.
- Cần chọn hoặc thay thuật toán ở runtime.

### Khi nên dùng

- Có ít nhất vài hành vi thật sự thay thế được.
- Thuật toán thay đổi độc lập với context.
- Conditional theo type liên tục tăng.
- Rule có độ phức tạp hoặc dependency riêng.

### Khi không nên dùng

- Chỉ có một thuật toán.
- Rule chỉ là một dòng đơn giản và không có khả năng tăng.
- Tạo nhiều class khiến việc đọc khó hơn lợi ích nhận được.
- Các “strategy” không cùng một contract thực sự.

### Ưu điểm

- Mỗi thuật toán cô lập.
- Dễ unit test.
- Context đơn giản hơn.
- Thêm strategy ít ảnh hưởng code ổn định.
- Có thể inject strategy theo runtime/config.

### Nhược điểm

- Tăng số class.
- Caller hoặc Factory phải chọn strategy.
- Có thể over-engineering với rule nhỏ.
- Nếu strategy cần quá nhiều dữ liệu, contract có thể trở nên cồng kềnh.

---

## 15. Level 2 After - DiscountStrategy

### Quá trình refactor

1. Tạo `DiscountStrategy`.
2. Chuyển từng công thức thành class riêng.
3. Inject `DiscountStrategy` vào `OrderCalculator`.
4. Calculator gọi strategy mà không biết công thức.
5. Dùng Factory để chuyển customer type thành strategy.

### Source hoàn chỉnh

```php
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
```

### Lệnh chạy

```bash
php level2-after/main.php regular
php level2-after/main.php member
php level2-after/main.php vip
php level2-after/main.php student
```

### Câu hỏi tương tác

1. `OrderCalculator` còn biết VIP giảm bao nhiêu phần trăm không?
2. Muốn thêm `BirthdayDiscount`, cần sửa những đâu?
3. Factory và Strategy đang đóng vai trò khác nhau thế nào?
4. Có thể inject Strategy trực tiếp mà không dùng Factory không?
5. Coupon nên là Strategy, Decorator hay một rule engine riêng?

### Điểm chốt

> Strategy chuyển “nhánh lựa chọn thuật toán” thành “object có hành vi”. Context không cần biết thuật toán bên trong, chỉ cần biết contract.

---

# PHẦN IV - SO SÁNH VÀ KẾT LUẬN

## 16. Factory và Strategy khác nhau thế nào?

| Tiêu chí | Factory | Strategy |
|---|---|---|
| Câu hỏi chính | Tạo object nào? | Dùng thuật toán/hành vi nào? |
| Trọng tâm | Object creation | Interchangeable behavior |
| Output | Một object phù hợp | Một object thực thi thuật toán |
| Caller | Không cần biết concrete class | Không cần biết chi tiết thuật toán |
| Conditional | Thường được gom vào Factory | Thường được thay bằng polymorphism trong Context |
| Có thể phối hợp? | Có | Có |

### Câu nói dễ nhớ

> Factory chọn “ai làm”. Strategy định nghĩa “làm như thế nào”.

## 17. Những hiểu lầm cần tránh

### “Có if là phải dùng pattern”

Sai. Conditional ngắn, ổn định và rõ ràng có thể là giải pháp tốt nhất.

### “Nhiều class là code clean”

Sai. Class chỉ có giá trị khi làm rõ trách nhiệm, contract hoặc điểm thay đổi.

### “Factory loại bỏ hoàn toàn if/else”

Sai. Factory thường gom logic lựa chọn vào đúng nơi.

### “Strategy và Factory giống nhau”

Sai. Factory quản lý creation; Strategy quản lý behavior. Factory có thể được dùng để tạo Strategy.

### “SOLID phải áp dụng đủ cả năm chữ trong mọi class”

Sai. SOLID là tập hợp heuristic để đánh giá thiết kế, không phải checklist máy móc.

## 18. Quy tắc ra quyết định thực tế

Trước khi thêm abstraction, hỏi:

1. Điểm này có thay đổi thường xuyên không?
2. Có nhiều implementation hoặc thuật toán thật sự không?
3. Có cần test độc lập không?
4. Caller có đang biết quá nhiều chi tiết không?
5. Chi phí abstraction có nhỏ hơn chi phí thay đổi trong tương lai không?

Nếu phần lớn câu trả lời là “không”, giữ code đơn giản.

## 19. Kịch bản thời gian đề xuất

| Thời gian | Nội dung |
|---:|---|
| 0-5 phút | Mục tiêu, thông điệp “before không đồng nghĩa sai” |
| 5-15 phút | Chạy Level 0 Before, phân tích pain point |
| 15-30 phút | Refactor OOP, giải thích 4 tính chất |
| 30-42 phút | Liên hệ SOLID trên Level 0 After |
| 42-52 phút | Level 1 Before và vấn đề tạo Payment |
| 52-62 phút | Refactor Factory |
| 62-72 phút | Level 2 Before và conditional thuật toán |
| 72-82 phút | Refactor Strategy |
| 82-90 phút | So sánh, Q&A, bài tập |

## 20. Bài tập cho team

### Bài 1 - OOP

Thêm `SubscriptionProduct`:

- Có giá theo tháng.
- Không có phí giao hàng.
- Không được tạo với số tháng nhỏ hơn 1.

### Bài 2 - Factory

Thêm `EWalletPayment`:

- Implement `PaymentMethod`.
- Nhận tên ví trong constructor.
- Factory tạo object từ type `e_wallet`.

### Bài 3 - Strategy

Thêm `BirthdayDiscount`:

- Giảm 25%.
- Tối đa 200.000 VND.
- Viết unit test cho các subtotal 100.000, 600.000 và 1.000.000.

### Bài 4 - Nâng cao

Thiết kế coupon mà không sửa các Strategy khách hàng. Thảo luận các hướng:

- Strategy kết hợp.
- Decorator.
- Discount rule pipeline.
- Specification.

## 21. Checklist review code sau seminar

- Object có tự bảo vệ trạng thái hợp lệ không?
- Class có quá nhiều lý do thay đổi không?
- Conditional này có thật sự là pain point không?
- Caller có đang tự tạo quá nhiều concrete dependency không?
- Có nhiều thuật toán cùng contract không?
- Interface có phục vụ nhu cầu thay thế/test thật không?
- Pattern làm code dễ hiểu hơn hay chỉ nhiều class hơn?
- Có thể bắt đầu đơn giản rồi refactor sau không?

## 22. Lời kết gợi ý

> Điều quan trọng không phải nhớ tên nhiều pattern. Điều quan trọng là nhìn ra loại thay đổi đang gây áp lực lên code.

> Khi dữ liệu và hành vi cần được bảo vệ, nghĩ đến OOP. Khi trách nhiệm và dependency bắt đầu rối, dùng SOLID để đánh giá. Khi việc tạo object trở thành vấn đề, cân nhắc Factory. Khi thuật toán cần thay thế, cân nhắc Strategy.

> Thiết kế tốt không phải thiết kế nhiều nhất. Thiết kế tốt là thiết kế vừa đủ cho mức độ thay đổi thực tế của hệ thống.

---

## 23. Chạy toàn bộ demo

```bash
php bin/run.php --level=0 --version=before --customer=member --payment=cash
php bin/run.php --level=0 --version=after --customer=vip
php bin/run.php --level=1 --version=before --payment=credit_card
php bin/run.php --level=1 --version=after --payment=bank_transfer
php bin/run.php --level=2 --version=before --customer=student --coupon=SALE50
php bin/run.php --level=2 --version=after --customer=vip
php tests/smoke.php
```
