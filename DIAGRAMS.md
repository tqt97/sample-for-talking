# UML, Flowchart và Sequence Diagram

> **Case study:** Giỏ hàng, thanh toán và chính sách giảm giá  
> **Phạm vi:** Level 0 - OOP + SOLID, Level 1 - Factory, Level 2 - Strategy  
> **Định dạng:** Mermaid, có thể xem trực tiếp trên GitHub, GitLab hoặc VS Code có Mermaid Preview.

---

## 1. Cách sử dụng file trong buổi live code

File này không thay thế [`LIVE-CODE-GUIDE.md`](LIVE-CODE-GUIDE.md). Hai file phục vụ hai mục đích khác nhau:

- `LIVE-CODE-GUIDE.md`: lời nói, giải thích, code sample và câu hỏi tương tác.
- `DIAGRAMS.md`: hình dung cấu trúc, quan hệ object và luồng chạy.

Thứ tự trình bày đề xuất:

1. Mở sơ đồ tổng quan ba level.
2. Chạy code `before`.
3. Dùng flowchart chỉ ra trách nhiệm đang trộn lẫn.
4. Refactor code.
5. Mở class diagram để giải thích quan hệ mới.
6. Mở sequence diagram để chứng minh các object phối hợp với nhau như thế nào.

> **Lưu ý khi nói:** Diagram là bản đồ hỗ trợ tư duy. Không nên bắt đầu bằng việc vẽ thật nhiều class rồi mới đi tìm vấn đề cần giải quyết.

---

# PHẦN I - BẢN ĐỒ TOÀN BỘ QUÁ TRÌNH

## 2. Roadmap từ code đơn giản đến pattern

```mermaid
flowchart LR
    A["Level 0 Before<br/>Procedural + Array + All-in-one"]
    B["Level 0 After<br/>OOP + SOLID nền tảng"]
    C["Level 1 Before<br/>Service tự chọn và tự new Payment"]
    D["Level 1 After<br/>Payment Factory"]
    E["Level 2 Before<br/>Calculator chứa nhiều thuật toán giảm giá"]
    F["Level 2 After<br/>Discount Strategy"]

    A -->|"Dữ liệu và trách nhiệm tăng"| B
    B -->|"Phương thức thanh toán tăng"| C
    C -->|"Tách logic khởi tạo object"| D
    D -->|"Chính sách giảm giá thay đổi"| E
    E -->|"Tách thuật toán thay thế được"| F
```

### Thông điệp cần nói

- Level sau không phủ nhận level trước.
- Mỗi lần refactor đều phải xuất phát từ một áp lực thay đổi cụ thể.
- OOP tạo nền tảng mô hình hóa.
- SOLID định hướng cách phân chia trách nhiệm và dependency.
- Factory xử lý câu hỏi: **tạo object nào?**
- Strategy xử lý câu hỏi: **dùng thuật toán nào?**

---

## 3. Decision flow: nên dừng ở level nào?

```mermaid
flowchart TD
    A["Bắt đầu từ bài toán hiện tại"] --> B{"Code nhỏ, ít thay đổi,<br/>dùng một lần?"}
    B -->|"Có"| C["Giữ code đơn giản<br/>Procedural có thể đủ tốt"]
    B -->|"Không"| D{"Domain có dữ liệu và<br/>quy tắc cần bảo vệ?"}
    D -->|"Có"| E["Áp dụng OOP<br/>Encapsulation + Abstraction"]
    D -->|"Không"| C

    E --> F{"Một class có nhiều<br/>lý do thay đổi?"}
    F -->|"Có"| G["Tách trách nhiệm<br/>theo SRP"]
    F -->|"Không"| H["Giữ cấu trúc hiện tại"]

    G --> I{"Logic tạo object có<br/>nhiều nhánh hoặc cấu hình?"}
    I -->|"Có"| J["Cân nhắc Factory"]
    I -->|"Không"| K{"Có nhiều thuật toán<br/>cùng mục tiêu?"}
    J --> K

    K -->|"Có"| L["Cân nhắc Strategy"]
    K -->|"Không"| M["Dừng refactor<br/>Không pattern hóa thêm"]
    L --> M
```

> **Điểm chốt:** Pattern là phương án trả lời cho một vấn đề thiết kế, không phải mục tiêu cuối cùng của code.

---

# PHẦN II - LEVEL 0 BEFORE

## 4. Flowchart của code procedural/all-in-one

```mermaid
flowchart TD
    A["Nhận customerType và paymentType"] --> B["Khởi tạo products bằng array"]
    B --> C["Lặp từng product"]
    C --> D{"Price và quantity hợp lệ?"}
    D -->|"Không"| E["Throw InvalidArgumentException"]
    D -->|"Có"| F["Cộng subtotal"]
    F --> G{"Product là physical?"}
    G -->|"Có"| H["Cộng delivery fee"]
    G -->|"Không"| I["Không cộng delivery fee"]
    H --> J{"Còn product?"}
    I --> J
    J -->|"Có"| C
    J -->|"Không"| K["Tính discount bằng if/elseif"]
    K --> L["Tính total"]
    L --> M{"Payment type?"}
    M -->|"cash"| N["Thu tiền mặt"]
    M -->|"bank_transfer"| O["Tạo yêu cầu chuyển khoản"]
    M -->|"khác"| P["Throw unsupported payment"]
    N --> Q["In hóa đơn"]
    O --> Q
```

### Hiện trạng thể hiện qua sơ đồ

- Một luồng duy nhất đang làm tất cả mọi việc.
- Validation, domain rule, discount, payment và presentation nằm trên cùng một trục.
- Code vẫn đúng với bài toán nhỏ.
- Mỗi chiều thay đổi mới làm flowchart dài thêm và tăng số nhánh.

---

## 5. Responsibility map của Level 0 Before

```mermaid
flowchart LR
    M["main.php"] --> A["Tạo dữ liệu sản phẩm"]
    M --> B["Validate sản phẩm"]
    M --> C["Tính tiền hàng"]
    M --> D["Tính phí giao hàng"]
    M --> E["Tính giảm giá"]
    M --> F["Chọn thanh toán"]
    M --> G["Thực hiện thanh toán"]
    M --> H["In hóa đơn"]
```

> **Câu nên nói:** Vấn đề không nằm ở số dòng. Vấn đề là một file có quá nhiều lý do độc lập để phải thay đổi.

---

# PHẦN III - LEVEL 0 AFTER: OOP

## 6. UML class diagram của domain giỏ hàng

```mermaid
classDiagram
    direction LR

    class Product {
        <<abstract>>
        -string name
        -int price
        +name() string
        +price() int
        +deliveryFee(int quantity) int
    }

    class PhysicalProduct {
        +deliveryFee(int quantity) int
    }

    class DigitalProduct {
        +deliveryFee(int quantity) int
    }

    class CartItem {
        -Product product
        -int quantity
        +lineTotal() int
        +deliveryFee() int
    }

    class ShoppingCart {
        -CartItem[] items
        +add(CartItem item) void
        +items() CartItem[]
    }

    class OrderSummary {
        <<readonly value object>>
        +int subtotal
        +int deliveryFee
        +int discount
        +int total
    }

    Product <|-- PhysicalProduct
    Product <|-- DigitalProduct
    CartItem *-- Product : contains
    ShoppingCart *-- CartItem : contains many
```

### Ý nghĩa quan hệ

- `<|--`: kế thừa.
- `*--`: composition; object cha chứa và quản lý object thành phần.
- `CartItem` phụ thuộc vào abstraction `Product`, không cần biết concrete product.

---

## 7. Bốn tính chất OOP trên cùng một sơ đồ

```mermaid
flowchart TD
    OOP["OOP trong case giỏ hàng"]

    OOP --> E["Encapsulation<br/>Đóng gói"]
    E --> E1["name và price là private readonly"]
    E --> E2["Constructor bảo vệ price >= 0"]
    E --> E3["CartItem bảo vệ quantity > 0"]

    OOP --> A["Abstraction<br/>Trừu tượng"]
    A --> A1["Product định nghĩa deliveryFee()"]
    A --> A2["Caller chỉ quan tâm contract"]

    OOP --> I["Inheritance<br/>Kế thừa"]
    I --> I1["PhysicalProduct extends Product"]
    I --> I2["DigitalProduct extends Product"]

    OOP --> P["Polymorphism<br/>Đa hình"]
    P --> P1["CartItem gọi product.deliveryFee()"]
    P --> P2["Cùng lời gọi, kết quả khác theo object thật"]
```

---

## 8. Sequence diagram: đa hình khi tính phí giao hàng

```mermaid
sequenceDiagram
    autonumber
    participant Calculator as OrderCalculator
    participant Cart as ShoppingCart
    participant Item as CartItem
    participant Product as Product concrete object

    Calculator->>Cart: items()
    Cart-->>Calculator: CartItem[]

    loop Mỗi CartItem
        Calculator->>Item: lineTotal()
        Item->>Product: price()
        Product-->>Item: price
        Item-->>Calculator: line total

        Calculator->>Item: deliveryFee()
        Item->>Product: deliveryFee(quantity)
        alt PhysicalProduct
            Product-->>Item: 30,000 x quantity
        else DigitalProduct
            Product-->>Item: 0
        end
        Item-->>Calculator: delivery fee
    end
```

> **Điểm chốt:** Polymorphism không có nghĩa là phải viết chữ “polymorphism” trong code. Nó xuất hiện khi cùng một contract có nhiều implementation và caller không cần kiểm tra concrete type.

---

## 9. UML class diagram của use case checkout sau refactor

```mermaid
classDiagram
    direction LR

    class CheckoutService {
        -OrderCalculator calculator
        -CashPayment payment
        -ReceiptPrinter printer
        +checkout(ShoppingCart cart, string customerType) void
    }

    class OrderCalculator {
        +calculate(ShoppingCart cart, string customerType) OrderSummary
    }

    class CashPayment {
        +pay(int amount) void
    }

    class ReceiptPrinter {
        +print(OrderSummary summary) void
    }

    class ShoppingCart
    class OrderSummary

    CheckoutService --> OrderCalculator : uses
    CheckoutService --> CashPayment : uses
    CheckoutService --> ReceiptPrinter : uses
    CheckoutService --> ShoppingCart : input
    OrderCalculator --> ShoppingCart : reads
    OrderCalculator --> OrderSummary : creates
    ReceiptPrinter --> OrderSummary : reads
```

---

## 10. Sequence diagram: full checkout ở Level 0 After

```mermaid
sequenceDiagram
    autonumber
    actor User
    participant Root as Composition Root
    participant Cart as ShoppingCart
    participant Service as CheckoutService
    participant Calculator as OrderCalculator
    participant Payment as CashPayment
    participant Printer as ReceiptPrinter

    User->>Root: Chạy chương trình với customerType
    Root->>Cart: new ShoppingCart()
    Root->>Cart: add(CartItem PhysicalProduct)
    Root->>Cart: add(CartItem DigitalProduct)
    Root->>Service: new CheckoutService(calculator, payment, printer)
    Root->>Service: checkout(cart, customerType)

    Service->>Calculator: calculate(cart, customerType)
    Calculator->>Cart: items()
    Cart-->>Calculator: CartItem[]
    Calculator-->>Service: OrderSummary

    Service->>Payment: pay(summary.total)
    Payment-->>Service: completed

    Service->>Printer: print(summary)
    Printer-->>Service: receipt output
    Service-->>Root: done
```

---

# PHẦN IV - SOLID

## 11. SOLID map trong case study

```mermaid
flowchart TD
    SOLID["SOLID"]

    SOLID --> S["S - Single Responsibility"]
    S --> S1["OrderCalculator: tính tiền"]
    S --> S2["Payment: thanh toán"]
    S --> S3["ReceiptPrinter: trình bày"]
    S --> S4["Factory: tạo object"]

    SOLID --> O["O - Open/Closed"]
    O --> O1["Thêm Product bằng subclass"]
    O --> O2["Thêm Payment implementation"]
    O --> O3["Thêm DiscountStrategy"]

    SOLID --> L["L - Liskov Substitution"]
    L --> L1["PhysicalProduct và DigitalProduct dùng thay Product"]
    L --> L2["Mọi PaymentMethod phải pay đúng contract"]
    L --> L3["Mọi DiscountStrategy trả discount hợp lệ"]

    SOLID --> I["I - Interface Segregation"]
    I --> I1["PaymentMethod chỉ có pay() cần thiết"]
    I --> I2["DiscountStrategy chỉ chứa hành vi giảm giá"]

    SOLID --> D["D - Dependency Inversion"]
    D --> D1["OrderCalculator phụ thuộc DiscountStrategy"]
    D --> D2["Caller làm việc qua PaymentMethod"]
    D --> D3["Dependency được inject từ composition root"]
```

---

## 12. SRP: trước và sau

```mermaid
flowchart LR
    subgraph Before["Before - một nơi nhiều trách nhiệm"]
        A["main.php / CheckoutService"] --> A1["Validate"]
        A --> A2["Calculate"]
        A --> A3["Create Payment"]
        A --> A4["Pay"]
        A --> A5["Print"]
    end

    subgraph After["After - trách nhiệm được phân tách"]
        B1["Product và CartItem<br/>bảo vệ domain"]
        B2["OrderCalculator<br/>tính tiền"]
        B3["PaymentMethodFactory<br/>tạo payment"]
        B4["PaymentMethod<br/>thanh toán"]
        B5["ReceiptPrinter<br/>trình bày"]
    end
```

### Cách giải thích đúng về SRP

- SRP không có nghĩa là một class chỉ được có một method.
- Một responsibility được hiểu là một **lý do thay đổi**.
- `ReceiptPrinter` thay đổi khi format output thay đổi.
- `OrderCalculator` thay đổi khi công thức tính tiền thay đổi.
- Hai thay đổi này không nên buộc sửa cùng một class.

---

## 13. OCP: extension point của hệ thống

```mermaid
flowchart LR
    Core["Core code ổn định"]
    Core --> P["Product abstraction"]
    Core --> PM["PaymentMethod interface"]
    Core --> DS["DiscountStrategy interface"]

    P --> P1["PhysicalProduct"]
    P --> P2["DigitalProduct"]
    P -.-> P3["SubscriptionProduct mới"]

    PM --> M1["CashPayment"]
    PM --> M2["BankTransferPayment"]
    PM --> M3["CreditCardPayment"]
    PM -.-> M4["EWalletPayment mới"]

    DS --> D1["NoDiscount"]
    DS --> D2["MemberDiscount"]
    DS --> D3["VipDiscount"]
    DS -.-> D4["HolidayDiscount mới"]
```

> **Lưu ý:** “Closed for modification” là định hướng giảm sửa code ổn định, không có nghĩa là tuyệt đối không bao giờ sửa file cũ. Factory dạng mapping vẫn cần bổ sung mapping khi có type mới.

---

## 14. LSP: substitution trong Product hierarchy

```mermaid
flowchart TD
    Caller["CartItem"] --> Contract["Product contract<br/>price() + deliveryFee()"]
    Contract --> Physical["PhysicalProduct"]
    Contract --> Digital["DigitalProduct"]

    Physical --> Rule1["Không phá invariant của Product"]
    Physical --> Rule2["deliveryFee trả int hợp lệ"]
    Digital --> Rule3["Không phá invariant của Product"]
    Digital --> Rule4["deliveryFee trả 0 hợp lệ"]

    Rule1 --> Safe["Caller thay object mà không đổi logic"]
    Rule2 --> Safe
    Rule3 --> Safe
    Rule4 --> Safe
```

### Vi phạm LSP minh họa

Một subclass sẽ có vấn đề nếu:

- Ném exception cho một input mà contract cha cho phép.
- Trả về giá trị mang ý nghĩa khác contract.
- Yêu cầu caller kiểm tra subclass trước khi gọi.

---

## 15. ISP: interface nhỏ và tập trung

```mermaid
classDiagram
    class PaymentMethod {
        <<interface>>
        +pay(int amount) void
    }

    class DiscountStrategy {
        <<interface>>
        +discountFor(int subtotal) int
        +name() string
    }

    class CashPayment
    class VipDiscount

    PaymentMethod <|.. CashPayment
    DiscountStrategy <|.. VipDiscount
```

> **Điểm chốt:** Không ép `PaymentMethod` phải có các method như `refund()`, `installment()`, `saveCard()` nếu không phải mọi implementation đều cần chúng.

---

## 16. DIP và Dependency Injection

```mermaid
flowchart BT
    ConcreteA["VipDiscount"] --> Abstraction["DiscountStrategy"]
    ConcreteB["MemberDiscount"] --> Abstraction
    HighLevel["OrderCalculator"] --> Abstraction
    Root["Composition Root"] --> ConcreteA
    Root --> HighLevel
    Root -.->|"inject"| Abstraction
```

### Phân biệt hai khái niệm

- **DIP:** nguyên tắc thiết kế; high-level module phụ thuộc abstraction.
- **Dependency Injection:** kỹ thuật truyền dependency từ bên ngoài vào object.

---

# PHẦN V - LEVEL 1: FACTORY

## 17. Flowchart Level 1 Before

```mermaid
flowchart TD
    A["CheckoutService.checkout(amount, paymentType)"] --> B{"paymentType"}
    B -->|"cash"| C["new CashPayment()"]
    B -->|"bank_transfer"| D["new BankTransferPayment()"]
    B -->|"credit_card"| E["new CreditCardPayment()"]
    B -->|"khác"| F["Throw exception"]
    C --> G["payment.pay(amount)"]
    D --> G
    E --> G
```

### Vấn đề được nhìn thấy

- `CheckoutService` vừa điều phối use case vừa biết concrete class.
- Thêm payment mới phải sửa service.
- Logic lựa chọn và logic sử dụng object đang nằm cùng một nơi.

---

## 18. UML Level 1 Before

```mermaid
classDiagram
    class CheckoutService {
        +checkout(int amount, string paymentType) void
    }

    class CashPayment {
        +pay(int amount) void
    }

    class BankTransferPayment {
        +pay(int amount) void
    }

    class CreditCardPayment {
        +pay(int amount) void
    }

    CheckoutService ..> CashPayment : creates
    CheckoutService ..> BankTransferPayment : creates
    CheckoutService ..> CreditCardPayment : creates
```

> **Điểm cần nói:** Các class có cùng method `pay()` nhưng compiler/runtime chưa được một interface chung bảo đảm contract.

---

## 19. UML Factory sau refactor

```mermaid
classDiagram
    direction LR

    class PaymentMethod {
        <<interface>>
        +pay(int amount) void
    }

    class CashPayment {
        +pay(int amount) void
    }

    class BankTransferPayment {
        +pay(int amount) void
    }

    class CreditCardPayment {
        +pay(int amount) void
    }

    class PaymentMethodFactory {
        +create(string type) PaymentMethod
    }

    class CheckoutService {
        -PaymentMethodFactory factory
        +checkout(int amount, string paymentType) void
    }

    PaymentMethod <|.. CashPayment
    PaymentMethod <|.. BankTransferPayment
    PaymentMethod <|.. CreditCardPayment

    CheckoutService --> PaymentMethodFactory : uses
    PaymentMethodFactory ..> CashPayment : creates
    PaymentMethodFactory ..> BankTransferPayment : creates
    PaymentMethodFactory ..> CreditCardPayment : creates
    PaymentMethodFactory --> PaymentMethod : returns
    CheckoutService --> PaymentMethod : calls
```

---

## 20. Sequence diagram của Factory

```mermaid
sequenceDiagram
    autonumber
    actor User
    participant Service as CheckoutService
    participant Factory as PaymentMethodFactory
    participant Payment as PaymentMethod implementation

    User->>Service: checkout(600000, "credit_card")
    Service->>Factory: create("credit_card")

    alt cash
        Factory->>Payment: new CashPayment()
    else bank_transfer
        Factory->>Payment: new BankTransferPayment()
    else credit_card
        Factory->>Payment: new CreditCardPayment()
    else unsupported
        Factory-->>Service: throw InvalidArgumentException
    end

    Factory-->>Service: PaymentMethod
    Service->>Payment: pay(600000)
    Payment-->>Service: completed
    Service-->>User: checkout completed
```

---

## 21. Factory flow: conditional không biến mất

```mermaid
flowchart LR
    Before["Conditional trong CheckoutService"]
    After["Conditional trong PaymentMethodFactory"]

    Before -->|"Refactor"| After
    After --> Benefit1["Service không biết concrete class"]
    After --> Benefit2["Quy tắc khởi tạo tập trung"]
    After --> Benefit3["Return type có contract"]
    After --> Cost1["Factory vẫn sửa khi thêm mapping"]
```

> **Điểm chốt:** Pattern không làm biến mất độ phức tạp. Nó đặt độ phức tạp vào đúng nơi có trách nhiệm quản lý nó.

---

# PHẦN VI - LEVEL 2: STRATEGY

## 22. Flowchart Level 2 Before

```mermaid
flowchart TD
    A["OrderCalculator.calculate(subtotal, customerType, coupon)"] --> B{"customerType"}
    B -->|"regular"| C["discount = 0"]
    B -->|"member"| D["discount = 10%"]
    B -->|"vip"| E["discount = 20%"]
    B -->|"student"| F["discount = min(15%, 100000)"]
    B -->|"khác"| G["Throw exception"]

    C --> H{"coupon == SALE50?"}
    D --> H
    E --> H
    F --> H

    H -->|"Có"| I["discount += 50000"]
    H -->|"Không"| J["Giữ discount"]
    I --> K["return max(0, subtotal - discount)"]
    J --> K
```

### Dấu hiệu cần Strategy

- Nhiều thuật toán cùng giải quyết một mục tiêu.
- Thuật toán được lựa chọn theo runtime context.
- Mỗi thuật toán có thể thay đổi và test độc lập.
- Conditional trong context tăng theo số biến thể.

---

## 23. UML Strategy sau refactor

```mermaid
classDiagram
    direction LR

    class DiscountStrategy {
        <<interface>>
        +discountFor(int subtotal) int
        +name() string
    }

    class NoDiscount {
        +discountFor(int subtotal) int
        +name() string
    }

    class MemberDiscount {
        +discountFor(int subtotal) int
        +name() string
    }

    class VipDiscount {
        +discountFor(int subtotal) int
        +name() string
    }

    class StudentDiscount {
        +discountFor(int subtotal) int
        +name() string
    }

    class OrderCalculator {
        -DiscountStrategy discountStrategy
        +calculate(int subtotal) int
    }

    class DiscountStrategyFactory {
        +create(string customerType) DiscountStrategy
    }

    DiscountStrategy <|.. NoDiscount
    DiscountStrategy <|.. MemberDiscount
    DiscountStrategy <|.. VipDiscount
    DiscountStrategy <|.. StudentDiscount

    OrderCalculator --> DiscountStrategy : delegates algorithm
    DiscountStrategyFactory --> DiscountStrategy : returns
    DiscountStrategyFactory ..> NoDiscount : creates
    DiscountStrategyFactory ..> MemberDiscount : creates
    DiscountStrategyFactory ..> VipDiscount : creates
    DiscountStrategyFactory ..> StudentDiscount : creates
```

---

## 24. Strategy roles

```mermaid
flowchart LR
    Client["Client / Composition Root"] -->|"chọn"| Concrete["Concrete Strategy"]
    Concrete -->|"inject"| Context["Context: OrderCalculator"]
    Context -->|"gọi contract"| Interface["DiscountStrategy"]
    Interface --> Algorithm["discountFor(subtotal)"]
```

### Vai trò trong ví dụ

| Vai trò Strategy | Class trong source |
|---|---|
| Strategy interface | `DiscountStrategy` |
| Concrete strategies | `NoDiscount`, `MemberDiscount`, `VipDiscount`, `StudentDiscount` |
| Context | `OrderCalculator` |
| Nơi lựa chọn strategy | `DiscountStrategyFactory` / Composition Root |

---

## 25. Sequence diagram của Strategy

```mermaid
sequenceDiagram
    autonumber
    actor User
    participant Root as Composition Root
    participant Factory as DiscountStrategyFactory
    participant Strategy as DiscountStrategy implementation
    participant Calculator as OrderCalculator

    User->>Root: Chạy với customerType = "vip"
    Root->>Factory: create("vip")
    Factory->>Strategy: new VipDiscount()
    Strategy-->>Factory: instance
    Factory-->>Root: DiscountStrategy

    Root->>Calculator: new OrderCalculator(strategy)
    Root->>Calculator: calculate(600000)
    Calculator->>Strategy: discountFor(600000)
    Strategy-->>Calculator: 120000
    Calculator-->>Root: 480000
    Root-->>User: Hiển thị strategy và total
```

---

## 26. Runtime replacement của Strategy

```mermaid
stateDiagram-v2
    [*] --> NoDiscount
    NoDiscount --> MemberDiscount : customer becomes member
    MemberDiscount --> VipDiscount : customer upgraded to VIP
    VipDiscount --> StudentDiscount : policy selected for student
    StudentDiscount --> NoDiscount : policy removed
```

> **Ý nghĩa:** `OrderCalculator` không đổi source code khi object strategy được thay bằng implementation khác.

---

# PHẦN VII - FACTORY VÀ STRATEGY

## 27. So sánh trực quan

```mermaid
flowchart LR
    Input["Runtime input"] --> Factory["Factory"]
    Factory -->|"Tạo object phù hợp"| Strategy["Concrete Strategy"]
    Strategy -->|"Được inject vào"| Context["Context"]
    Context -->|"Ủy quyền hành vi"| Strategy

    Q1["Factory trả lời:<br/>Tạo object nào?"] --> Factory
    Q2["Strategy trả lời:<br/>Dùng thuật toán nào?"] --> Strategy
```

---

## 28. Factory và Strategy khác nhau ở đâu?

```mermaid
flowchart TD
    Start["Có conditional"] --> Q{"Conditional đang quyết định điều gì?"}
    Q -->|"Concrete class cần khởi tạo"| F["Factory candidate"]
    Q -->|"Thuật toán/hành vi cần thực thi"| S["Strategy candidate"]
    Q -->|"Chỉ một rule nhỏ, ổn định"| N["Có thể giữ if/else"]

    F --> F1["Ẩn new và cấu hình object"]
    S --> S1["Đóng gói thuật toán thay thế được"]
```

| Tiêu chí | Factory | Strategy |
|---|---|---|
| Mục đích chính | Tạo object | Thay đổi hành vi/thuật toán |
| Câu hỏi | Tạo class nào? | Chạy cách xử lý nào? |
| Output | Một object phù hợp | Kết quả của thuật toán |
| Caller biết concrete class? | Không cần | Không cần |
| Có thể dùng chung? | Có | Có |

---

# PHẦN VIII - FULL FLOW TÍCH HỢP

## 29. Kiến trúc đích khi kết hợp OOP, SOLID, Factory và Strategy

> Sơ đồ dưới đây là kiến trúc tích hợp mang tính tổng hợp của ba level. Source hiện tại tách level để dễ học; sơ đồ này cho thấy cách các phần có thể phối hợp trong một ứng dụng hoàn chỉnh.

```mermaid
classDiagram
    direction LR

    class Product {
        <<abstract>>
        -string name
        -int price
        +price() int
        +deliveryFee(int quantity) int
    }
    class PhysicalProduct
    class DigitalProduct
    Product <|-- PhysicalProduct
    Product <|-- DigitalProduct

    class CartItem {
        -Product product
        -int quantity
        +lineTotal() int
        +deliveryFee() int
    }
    class ShoppingCart {
        -CartItem[] items
        +add(CartItem item) void
        +items() CartItem[]
    }
    CartItem *-- Product
    ShoppingCart *-- CartItem

    class DiscountStrategy {
        <<interface>>
        +discountFor(int subtotal) int
    }
    class MemberDiscount
    class VipDiscount
    DiscountStrategy <|.. MemberDiscount
    DiscountStrategy <|.. VipDiscount

    class OrderCalculator {
        -DiscountStrategy strategy
        +calculate(ShoppingCart cart) OrderSummary
    }
    OrderCalculator --> ShoppingCart
    OrderCalculator --> DiscountStrategy

    class PaymentMethod {
        <<interface>>
        +pay(int amount) void
    }
    class CashPayment
    class CreditCardPayment
    PaymentMethod <|.. CashPayment
    PaymentMethod <|.. CreditCardPayment

    class PaymentMethodFactory {
        +create(string type) PaymentMethod
    }
    PaymentMethodFactory --> PaymentMethod

    class CheckoutService {
        -OrderCalculator calculator
        -PaymentMethodFactory paymentFactory
        -ReceiptPrinter printer
        +checkout(ShoppingCart cart, string paymentType) void
    }
    CheckoutService --> OrderCalculator
    CheckoutService --> PaymentMethodFactory
    CheckoutService --> PaymentMethod
    CheckoutService --> ReceiptPrinter
```

---

## 30. Full flowchart tích hợp

```mermaid
flowchart TD
    A["Nhận cart, customerType, paymentType"] --> B["DiscountStrategyFactory.create(customerType)"]
    B --> C["Tạo DiscountStrategy"]
    C --> D["Inject Strategy vào OrderCalculator"]
    D --> E["OrderCalculator đọc CartItem"]
    E --> F["Tính subtotal bằng lineTotal()"]
    F --> G["Tính delivery bằng polymorphism"]
    G --> H["Strategy tính discount"]
    H --> I["Tạo OrderSummary"]
    I --> J["PaymentMethodFactory.create(paymentType)"]
    J --> K["Tạo PaymentMethod"]
    K --> L["PaymentMethod.pay(total)"]
    L --> M["ReceiptPrinter.print(summary)"]
    M --> N["Checkout hoàn tất"]
```

---

## 31. Full sequence diagram tích hợp

```mermaid
sequenceDiagram
    autonumber
    actor User
    participant App as Composition Root / Controller
    participant DFactory as DiscountStrategyFactory
    participant Strategy as DiscountStrategy
    participant Calculator as OrderCalculator
    participant Cart as ShoppingCart
    participant Item as CartItem
    participant Product as Product
    participant PFactory as PaymentMethodFactory
    participant Payment as PaymentMethod
    participant Printer as ReceiptPrinter

    User->>App: checkout(cart, customerType, paymentType)

    App->>DFactory: create(customerType)
    DFactory-->>App: DiscountStrategy
    App->>Calculator: new OrderCalculator(strategy)

    App->>Calculator: calculate(cart)
    Calculator->>Cart: items()
    Cart-->>Calculator: CartItem[]

    loop Mỗi item
        Calculator->>Item: lineTotal()
        Item->>Product: price()
        Product-->>Item: price
        Item-->>Calculator: line total

        Calculator->>Item: deliveryFee()
        Item->>Product: deliveryFee(quantity)
        Product-->>Item: fee theo loại product
        Item-->>Calculator: delivery fee
    end

    Calculator->>Strategy: discountFor(subtotal)
    Strategy-->>Calculator: discount
    Calculator-->>App: OrderSummary

    App->>PFactory: create(paymentType)
    PFactory-->>App: PaymentMethod
    App->>Payment: pay(summary.total)
    Payment-->>App: payment completed

    App->>Printer: print(summary)
    Printer-->>App: receipt output
    App-->>User: checkout completed
```

---

## 32. Component diagram cho ứng dụng hoàn chỉnh

```mermaid
flowchart LR
    UI["CLI / HTTP Controller"] --> App["Application Layer<br/>CheckoutService"]

    App --> Domain["Domain Layer<br/>Product, CartItem, ShoppingCart"]
    App --> Calc["Domain Service<br/>OrderCalculator"]
    App --> Factory["Creation<br/>PaymentMethodFactory"]
    App --> Output["Presentation<br/>ReceiptPrinter"]

    Calc --> Strategy["Policy<br/>DiscountStrategy"]
    Factory --> Payments["Payment implementations"]
```

### Mapping theo layer

- **UI/Entry point:** nhận input và gọi use case.
- **Application:** điều phối thứ tự thực hiện.
- **Domain:** biểu diễn dữ liệu và quy tắc cốt lõi.
- **Policy/Strategy:** thuật toán nghiệp vụ thay đổi.
- **Factory:** chuyển input/config thành object.
- **Presentation:** hiển thị kết quả.

---

# PHẦN IX - LUỒNG LỖI VÀ VALIDATION

## 33. Error flow cơ bản

```mermaid
flowchart TD
    A["Input"] --> B{"Price >= 0?"}
    B -->|"Không"| E1["InvalidArgumentException"]
    B -->|"Có"| C{"Quantity > 0?"}
    C -->|"Không"| E2["InvalidArgumentException"]
    C -->|"Có"| D{"Payment type hỗ trợ?"}
    D -->|"Không"| E3["Unsupported payment exception"]
    D -->|"Có"| F["Tính đơn hàng"]
    F --> G["Guard total >= 0"]
    G --> H["Thanh toán và in hóa đơn"]
```

### Điểm cần nhấn mạnh

- Encapsulation giúp lỗi dữ liệu bị chặn ngay khi object được tạo.
- Factory là nơi hợp lý để báo lỗi type không hỗ trợ.
- Strategy cần bảo đảm output tuân theo contract nghiệp vụ.
- Demo dùng exception để rõ luồng; production cần error handling phù hợp với ứng dụng.

---

# PHẦN X - TESTING VIEW

## 34. Test pyramid cho case study

```mermaid
flowchart TD
    E2E["Ít test end-to-end<br/>Full checkout"]
    Integration["Một số integration test<br/>Service + Factory + Strategy"]
    Unit["Nhiều unit test<br/>Product, CartItem, Calculator,<br/>Factory, từng Strategy"]

    Unit --> Integration
    Integration --> E2E
```

---

## 35. Unit test map

```mermaid
flowchart LR
    T1["Product tests"] --> C1["Reject negative price"]
    T2["CartItem tests"] --> C2["Reject non-positive quantity"]
    T3["OrderCalculator tests"] --> C3["Subtotal + delivery + discount"]
    T4["PaymentFactory tests"] --> C4["Map type đúng implementation"]
    T5["Strategy tests"] --> C5["Mỗi policy đúng công thức"]
    T6["CheckoutService tests"] --> C6["Dependencies được gọi đúng thứ tự"]
```

---

# PHẦN XI - CHEAT SHEET KHI TRÌNH BÀY

## 36. Một câu mô tả cho từng khái niệm

| Khái niệm | Câu nói ngắn |
|---|---|
| Encapsulation | Object tự bảo vệ trạng thái hợp lệ của nó. |
| Abstraction | Caller biết cần gọi gì, không cần biết chi tiết làm thế nào. |
| Inheritance | Class con kế thừa contract và hành vi chung từ class cha. |
| Polymorphism | Cùng một lời gọi nhưng object khác nhau xử lý khác nhau. |
| SRP | Một module nên có một nhóm lý do thay đổi gắn kết. |
| OCP | Mở rộng bằng implementation mới, giảm sửa logic ổn định. |
| LSP | Object con thay object cha mà caller vẫn hoạt động đúng. |
| ISP | Interface nhỏ, tập trung, không ép implementation phụ thuộc method thừa. |
| DIP | High-level policy phụ thuộc abstraction thay vì concrete detail. |
| Factory | Gom và che giấu logic tạo object. |
| Strategy | Đóng gói các thuật toán có thể thay thế cho nhau. |

---

## 37. Những hiểu lầm nên chặn ngay

```mermaid
flowchart TD
    M1["OOP = nhiều class"] --> C1["Sai: OOP là mô hình hóa object và hành vi"]
    M2["SOLID là luật bắt buộc"] --> C2["Sai: SOLID là heuristic thiết kế"]
    M3["if/else luôn xấu"] --> C3["Sai: conditional nhỏ và ổn định vẫn hợp lý"]
    M4["Factory xóa conditional"] --> C4["Sai: Factory gom conditional tạo object"]
    M5["Strategy luôn tốt hơn if"] --> C5["Sai: Strategy có chi phí abstraction"]
    M6["Nhiều abstraction = enterprise"] --> C6["Sai: abstraction chỉ có giá trị khi giảm chi phí thay đổi"]
```

---

# PHẦN XII - TIMELINE DÙNG DIAGRAM TRONG SEMINAR

## 38. Gợi ý trình tự 75-90 phút

```mermaid
gantt
    title Timeline live code OOP - SOLID - Factory - Strategy
    dateFormat  HH:mm
    axisFormat  %H:%M

    section Mở đầu
    Bài toán và roadmap                  :a1, 09:00, 10m

    section Level 0
    Chạy procedural before               :a2, after a1, 8m
    OOP và domain model                  :a3, after a2, 15m
    SOLID và checkout flow               :a4, after a3, 15m

    section Level 1
    Vấn đề tạo Payment                   :a5, after a4, 7m
    Refactor Factory                     :a6, after a5, 10m

    section Level 2
    Vấn đề thuật toán discount           :a7, after a6, 7m
    Refactor Strategy                    :a8, after a7, 10m

    section Kết thúc
    Full flow, so sánh và Q&A            :a9, after a8, 8m
```

> Mermaid Gantt dùng giờ minh họa để thể hiện thời lượng tương đối; có thể đổi mốc bắt đầu theo lịch seminar thực tế.

---

# PHẦN XIII - CHECKLIST REVIEW SƠ ĐỒ VÀ CODE

## 39. Checklist trước khi áp dụng abstraction

- [ ] Bài toán có thật sự có nhiều biến thể không?
- [ ] Conditional có đang tăng thường xuyên không?
- [ ] Các nhánh có cùng một contract/hành vi chung không?
- [ ] Có nhu cầu test từng biến thể độc lập không?
- [ ] Caller có đang biết quá nhiều concrete class không?
- [ ] Dependency có cần thay thế trong test hoặc runtime không?
- [ ] Chi phí thêm interface/class có thấp hơn chi phí bảo trì hiện tại không?

## 40. Checklist phân biệt Factory và Strategy

- [ ] Conditional quyết định `new` class nào: cân nhắc Factory.
- [ ] Conditional quyết định chạy công thức nào: cân nhắc Strategy.
- [ ] Factory trả về object theo abstraction.
- [ ] Strategy được context gọi qua contract chung.
- [ ] Không tạo Factory nếu chỉ có một implementation ổn định.
- [ ] Không tạo Strategy nếu thuật toán ngắn, cố định và không cần thay thế.

---

# KẾT LUẬN

## 41. Sơ đồ tổng kết cuối buổi

```mermaid
flowchart LR
    Problem["Yêu cầu thay đổi"] --> Observe["Quan sát pain point"]
    Observe --> OOP["Mô hình hóa bằng OOP"]
    OOP --> SOLID["Phân chia trách nhiệm bằng SOLID"]
    SOLID --> Factory["Factory khi creation phức tạp"]
    SOLID --> Strategy["Strategy khi algorithm thay đổi"]
    Factory --> Maintainable["Code dễ mở rộng và test hơn"]
    Strategy --> Maintainable
    Maintainable --> Review["Đánh giá lại chi phí abstraction"]
```

### Câu kết đề xuất

> Chúng ta không refactor để có nhiều class hơn. Chúng ta refactor để mỗi thay đổi trong tương lai chạm vào ít nơi hơn, dễ kiểm thử hơn và ít làm hỏng các phần không liên quan hơn.

> OOP, SOLID và Design Pattern không thay thế tư duy. Chúng chỉ cung cấp ngôn ngữ chung và các cấu trúc đã được kiểm chứng để chúng ta diễn đạt quyết định thiết kế rõ ràng hơn.
