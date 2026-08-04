# OOP, SOLID, Factory & Strategy Live Code

Case study xuyên suốt: **giỏ hàng và thanh toán đơn hàng**.

## Yêu cầu

- PHP 8.1+
- Không framework
- Không Composer
- Không gọi API thật

## Cấu trúc

| Phần | Before | After | Trọng tâm |
| --- | --- | --- | --- |
| Level 0 | Array + procedural + all-in-one | Product, CartItem, ShoppingCart, service | OOP + SOLID |
| Level 1 | `if/elseif` khởi tạo payment | `PaymentMethodFactory` | Factory |
| Level 2 | `if/elseif` tính giảm giá | `DiscountStrategy` | Strategy |

## Tài liệu live talk

Mở [`LIVE-CODE-GUIDE.md`](LIVE-CODE-GUIDE.md) để sử dụng tài liệu tổng hợp khi seminar. File chứa lời dẫn, phân tích đúng/sai, ưu nhược điểm, code before/after đầy đủ, câu hỏi tương tác và các điểm chốt cho cả ba level.

## Chạy nhanh

```bash
php level0-before/main.php member cash
php level0-after/main.php member
php level1-before/main.php credit_card
php level1-after/main.php bank_transfer
php level2-before/main.php student SALE50
php level2-after/main.php vip
```

Hoặc dùng runner:

```bash
php bin/run.php --level=0 --version=before --type=member
php bin/run.php --level=1 --version=after --type=credit_card
php bin/run.php --level=2 --version=after --type=vip
```

## Smoke test

```bash
php tests/smoke.php
```

## Luồng live code đề xuất

1. Chạy Level 0 Before và hỏi team: dữ liệu nào đang không được bảo vệ?
2. Tách `Product`, `CartItem`, `ShoppingCart` để giải thích encapsulation.
3. Tạo `Product` abstract, `PhysicalProduct`, `DigitalProduct` để giải thích abstraction, inheritance và polymorphism.
4. Tách `OrderCalculator`, `CashPayment`, `ReceiptPrinter`, `CheckoutService` để nói về SRP và DI.
5. Mở Level 1 Before, thêm payment mới và quan sát `if/elseif` tăng lên.
6. Chuyển phần khởi tạo sang `PaymentMethodFactory`.
7. Mở Level 2 Before, thêm loại khách hàng mới và quan sát thuật toán giảm giá tăng nhánh.
8. Tách từng thuật toán thành `DiscountStrategy`; chọn strategy lúc runtime.

## Điểm cần nhấn mạnh

- OOP không phải chỉ là đổi array thành class.
- SOLID không yêu cầu mỗi class chỉ có một method; class cần có một lý do thay đổi rõ ràng.
- Factory quản lý **cách tạo object**.
- Strategy quản lý **cách thực hiện một hành vi/thuật toán**.
- Có thể dùng Factory để tạo Strategy, nhưng hai pattern giải quyết hai vấn đề khác nhau.
