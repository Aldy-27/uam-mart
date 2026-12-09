# Entity Relationship Diagram (ERD) — SIM Kopma (UAM Mart)

Dokumen ini memetakan seluruh struktur tabel dan relasi basis data **SIM Kopma (UAM Mart)** sesuai dengan file migration di `database/migrations/` dan spesifikasi pada [Laporan_Lengkap_UAM_Mart.docx](./Laporan_Lengkap_UAM_Mart.docx).

> **Catatan:** Tabel infrastruktur bawaan Laravel (`cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `sessions`, `password_reset_tokens`) tidak ditampilkan pada diagram bisnis utama agar relasi inti sistem tetap ringkas dan mudah dibaca.

---

## 1. ERD Lengkap (Seluruh Entitas Bisnis)

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar role
        boolean is_active
    }

    vendors {
        bigint id PK
        varchar code UK
        varchar type
        varchar name
        varchar whatsapp
        boolean is_active
    }

    categories {
        bigint id PK
        varchar name UK
        boolean is_active
    }

    products {
        bigint id PK
        varchar code UK
        varchar name
        bigint category_id FK
        varchar unit
        varchar ownership_type
        bigint consignor_id FK
        decimal purchase_price
        decimal moving_average_cost
        decimal consignment_price
        decimal selling_price
        int stock
        int min_stock
        boolean is_active
    }

    purchase_orders {
        bigint id PK
        varchar po_number UK
        bigint vendor_id FK
        date order_date
        varchar status
        decimal total_amount
        bigint created_by FK
        bigint updated_by FK
    }

    purchase_order_items {
        bigint id PK
        bigint purchase_order_id FK
        bigint product_id FK
        int quantity_ordered
        decimal estimated_unit_price
        decimal subtotal
    }

    grns {
        bigint id PK
        varchar grn_number UK
        bigint purchase_order_id UK
        bigint vendor_id FK
        varchar delivery_note_number
        varchar invoice_number
        date received_date
        decimal total_amount
        bigint received_by FK
    }

    grn_items {
        bigint id PK
        bigint grn_id FK
        bigint purchase_order_item_id FK
        bigint product_id FK
        int quantity_ordered
        int quantity_received
        int quantity_passed_qc
        int quantity_failed_qc
        int quantity_shortage
        decimal unit_price
        decimal subtotal
    }

    direct_purchases {
        bigint id PK
        varchar purchase_number UK
        date purchase_date
        varchar seller_name
        decimal total_amount
        bigint created_by FK
    }

    direct_purchase_items {
        bigint id PK
        bigint direct_purchase_id FK
        bigint product_id FK
        int quantity
        decimal unit_price
        decimal subtotal
    }

    vendor_returns {
        bigint id PK
        varchar return_number UK
        bigint vendor_id FK
        varchar source_type
        bigint grn_id FK
        date return_date
        decimal total_amount
        bigint created_by FK
    }

    vendor_return_items {
        bigint id PK
        bigint vendor_return_id FK
        bigint grn_item_id FK
        bigint product_id FK
        int quantity
        decimal unit_cost
        decimal subtotal
    }

    stock_movements {
        bigint id PK
        bigint product_id FK
        varchar ownership_type
        varchar direction
        varchar source_type
        varchar reference_type
        bigint reference_id
        varchar reference_number
        int quantity_change
        int stock_before
        int stock_after
        decimal unit_cost
        decimal moving_average_after
        bigint created_by FK
        timestamp movement_date
    }

    manual_stock_outs {
        bigint id PK
        varchar reference_number UK
        bigint product_id FK
        varchar ownership_type
        int quantity
        varchar reason_type
        text reason
        decimal unit_cost
        decimal total_cost
        timestamp occurred_at
        bigint created_by FK
    }

    stock_opnames {
        bigint id PK
        varchar opname_number UK
        date opname_date
        varchar status
        bigint created_by FK
        bigint confirmed_by FK
    }

    stock_opname_items {
        bigint id PK
        bigint stock_opname_id FK
        bigint product_id FK
        varchar ownership_type
        int system_stock
        int physical_stock
        int difference
        decimal unit_cost
        decimal difference_value
    }

    consignment_receipts {
        bigint id PK
        varchar receipt_number UK
        bigint consignor_id FK
        date received_date
        bigint received_by FK
    }

    consignment_receipt_items {
        bigint id PK
        bigint consignment_receipt_id FK
        bigint product_id FK
        int quantity
        decimal consignment_price
        decimal selling_price
    }

    consignment_returns {
        bigint id PK
        varchar return_number UK
        bigint consignor_id FK
        date return_date
        varchar reason_type
        bigint processed_by FK
    }

    consignment_return_items {
        bigint id PK
        bigint consignment_return_id FK
        bigint product_id FK
        int quantity
        decimal consignment_price
    }

    consignment_settlements {
        bigint id PK
        varchar settlement_number UK
        bigint consignor_id FK
        date period_start
        date period_end
        decimal gross_payable
        decimal return_deduction
        decimal prior_period_adjustment
        decimal net_payable
        varchar status
        timestamp paid_at
        bigint paid_by FK
        bigint created_by FK
    }

    sales {
        bigint id PK
        varchar receipt_number UK
        timestamp sold_at
        bigint cashier_id FK
        decimal subtotal
        decimal total_discount
        decimal grand_total
        varchar payment_method
        decimal paid_amount
        decimal change_amount
        varchar status
        bigint voided_by FK
    }

    sale_items {
        bigint id PK
        bigint sale_id FK
        bigint product_id FK
        varchar ownership_type
        bigint consignor_id FK
        int quantity
        int returned_quantity
        decimal selling_price
        decimal cost_price
        decimal consignment_price
        decimal net_total
        bigint consignment_settlement_id FK
        boolean is_consignment_settled
    }

    customer_returns {
        bigint id PK
        varchar return_number UK
        bigint sale_id FK
        timestamp return_date
        decimal total_refund_amount
        bigint processed_by FK
    }

    customer_return_items {
        bigint id PK
        bigint customer_return_id FK
        bigint sale_item_id FK
        bigint product_id FK
        varchar ownership_type
        bigint consignor_id FK
        int quantity
        boolean is_resellable
        decimal unit_refund_amount
        decimal refund_subtotal
        decimal unit_cost
        decimal consignment_price
    }

    consignment_settlement_items {
        bigint id PK
        bigint consignment_settlement_id FK
        varchar item_type
        bigint sale_item_id FK
        bigint customer_return_item_id FK
        bigint product_id FK
        int quantity
        decimal consignment_price
        decimal amount
    }

    consignment_adjustments {
        bigint id PK
        bigint consignor_id FK
        varchar source_type
        bigint sale_item_id FK
        bigint customer_return_item_id FK
        bigint original_settlement_id FK
        bigint applied_settlement_id FK
        int quantity
        decimal consignment_price
        decimal deduction_amount
        boolean is_applied
    }

    low_stock_notifications {
        bigint id PK
        bigint product_id FK
        int current_stock
        int min_stock
        varchar status
        timestamp triggered_at
        timestamp resolved_at
    }

    categories |o--o{ products : "mengkategorikan"
    vendors |o--o{ products : "menitipkan"
    vendors ||--o{ purchase_orders : "menerima PO"
    vendors ||--o{ grns : "mengirim barang"
    vendors ||--o{ vendor_returns : "menerima retur"
    vendors ||--o{ consignment_receipts : "menitipkan barang"
    vendors ||--o{ consignment_returns : "menerima retur titipan"
    vendors ||--o{ consignment_settlements : "menerima setoran"
    vendors |o--o{ sale_items : "pemilik item titipan"
    vendors |o--o{ customer_return_items : "retur item titipan"
    vendors ||--o{ consignment_adjustments : "penyesuaian setoran"

    users ||--o{ purchase_orders : "membuat"
    users ||--o{ grns : "menerima"
    users ||--o{ direct_purchases : "mencatat"
    users ||--o{ vendor_returns : "membuat"
    users ||--o{ stock_movements : "mencatat"
    users ||--o{ manual_stock_outs : "mengeluarkan"
    users ||--o{ stock_opnames : "membuat dan konfirmasi"
    users ||--o{ consignment_receipts : "menerima"
    users ||--o{ consignment_returns : "memproses"
    users ||--o{ consignment_settlements : "membuat dan melunasi"
    users ||--o{ sales : "melayani dan void"
    users ||--o{ customer_returns : "memproses"

    purchase_orders ||--|{ purchase_order_items : "memiliki"
    purchase_orders ||--o| grns : "diterima penuh 1:1"
    purchase_order_items |o--o{ grn_items : "direalisasikan"

    grns ||--|{ grn_items : "memiliki"
    grns |o--o{ vendor_returns : "asal retur gagal QC"
    grn_items |o--o{ vendor_return_items : "item gagal QC"

    direct_purchases ||--|{ direct_purchase_items : "memiliki"
    vendor_returns ||--|{ vendor_return_items : "memiliki"
    stock_opnames ||--|{ stock_opname_items : "memiliki"

    consignment_receipts ||--|{ consignment_receipt_items : "memiliki"
    consignment_returns ||--|{ consignment_return_items : "memiliki"

    sales ||--|{ sale_items : "memiliki"
    sales ||--o{ customer_returns : "memiliki"
    sale_items ||--o{ customer_return_items : "diretur"
    customer_returns ||--|{ customer_return_items : "memiliki"

    consignment_settlements |o--o{ sale_items : "mengunci baris lunas"
    consignment_settlements ||--|{ consignment_settlement_items : "merinci"
    sale_items |o--o{ consignment_settlement_items : "direkap"
    customer_return_items |o--o{ consignment_settlement_items : "memotong"

    sale_items ||--o{ consignment_adjustments : "koreksi pasca lunas"
    customer_return_items |o--o{ consignment_adjustments : "sumber potongan"
    consignment_settlements ||--o{ consignment_adjustments : "setoran asal"
    consignment_settlements |o--o{ consignment_adjustments : "dipotong di setoran"

    products ||--o{ purchase_order_items : "dipesan"
    products ||--o{ grn_items : "diterima"
    products ||--o{ direct_purchase_items : "dibeli langsung"
    products ||--o{ vendor_return_items : "diretur ke vendor"
    products ||--o{ stock_movements : "mutasi kartu stok"
    products ||--o{ manual_stock_outs : "dikeluarkan manual"
    products ||--o{ stock_opname_items : "dihitung fisik"
    products ||--o{ consignment_receipt_items : "diterima titipan"
    products ||--o{ consignment_return_items : "diretur ke penitip"
    products ||--o{ sale_items : "terjual di POS"
    products ||--o{ customer_return_items : "diretur pembeli"
    products ||--o{ consignment_settlement_items : "direkap setoran"
    products ||--o{ low_stock_notifications : "memicu notifikasi"
```

---

## 2. Pemecahan ERD per Domain (Untuk Keterbacaan)

### 2.1 Master Data, Persediaan, & Stock Opname

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar role
        boolean is_active
    }
    categories {
        bigint id PK
        varchar name UK
        boolean is_active
    }
    vendors {
        bigint id PK
        varchar code UK
        varchar type
        varchar name
        varchar whatsapp
        boolean is_active
    }
    products {
        bigint id PK
        varchar code UK
        varchar name
        bigint category_id FK
        varchar unit
        varchar ownership_type
        bigint consignor_id FK
        decimal purchase_price
        decimal moving_average_cost
        decimal consignment_price
        decimal selling_price
        int stock
        int min_stock
        boolean is_active
    }
    stock_movements {
        bigint id PK
        bigint product_id FK
        varchar ownership_type
        varchar direction
        varchar source_type
        varchar reference_type
        bigint reference_id
        varchar reference_number
        int quantity_change
        int stock_before
        int stock_after
        decimal unit_cost
        decimal moving_average_after
        bigint created_by FK
        timestamp movement_date
    }
    manual_stock_outs {
        bigint id PK
        varchar reference_number UK
        bigint product_id FK
        varchar ownership_type
        int quantity
        varchar reason_type
        text reason
        decimal unit_cost
        decimal total_cost
        timestamp occurred_at
        bigint created_by FK
    }
    stock_opnames {
        bigint id PK
        varchar opname_number UK
        date opname_date
        varchar status
        bigint created_by FK
        bigint confirmed_by FK
    }
    stock_opname_items {
        bigint id PK
        bigint stock_opname_id FK
        bigint product_id FK
        varchar ownership_type
        int system_stock
        int physical_stock
        int difference
        decimal unit_cost
        decimal difference_value
    }
    low_stock_notifications {
        bigint id PK
        bigint product_id FK
        int current_stock
        int min_stock
        varchar status
        timestamp triggered_at
        timestamp resolved_at
    }

    categories |o--o{ products : "category_id"
    vendors |o--o{ products : "consignor_id"
    products ||--o{ stock_movements : "product_id"
    products ||--o{ manual_stock_outs : "product_id"
    products ||--o{ stock_opname_items : "product_id"
    products ||--o{ low_stock_notifications : "product_id"
    stock_opnames ||--|{ stock_opname_items : "stock_opname_id"
    users ||--o{ stock_movements : "created_by"
    users ||--o{ manual_stock_outs : "created_by"
    users ||--o{ stock_opnames : "created_by / confirmed_by"
```

### 2.2 Pembelian (PO, GRN, Pembelian Langsung, Retur Vendor)

```mermaid
erDiagram
    vendors {
        bigint id PK
        varchar type
        varchar name
    }
    products {
        bigint id PK
        varchar code UK
        varchar name
        decimal moving_average_cost
        int stock
    }
    purchase_orders {
        bigint id PK
        varchar po_number UK
        bigint vendor_id FK
        date order_date
        varchar status
        decimal total_amount
        timestamp sent_via_whatsapp_at
        bigint created_by FK
    }
    purchase_order_items {
        bigint id PK
        bigint purchase_order_id FK
        bigint product_id FK
        int quantity_ordered
        decimal estimated_unit_price
        decimal subtotal
    }
    grns {
        bigint id PK
        varchar grn_number UK
        bigint purchase_order_id UK
        bigint vendor_id FK
        varchar delivery_note_number
        varchar invoice_number
        date received_date
        decimal total_amount
        bigint received_by FK
    }
    grn_items {
        bigint id PK
        bigint grn_id FK
        bigint purchase_order_item_id FK
        bigint product_id FK
        int quantity_ordered
        int quantity_received
        int quantity_passed_qc
        int quantity_failed_qc
        int quantity_shortage
        decimal unit_price
        decimal subtotal
    }
    direct_purchases {
        bigint id PK
        varchar purchase_number UK
        date purchase_date
        varchar seller_name
        varchar receipt_number
        decimal total_amount
        bigint created_by FK
    }
    direct_purchase_items {
        bigint id PK
        bigint direct_purchase_id FK
        bigint product_id FK
        int quantity
        decimal unit_price
        decimal subtotal
    }
    vendor_returns {
        bigint id PK
        varchar return_number UK
        bigint vendor_id FK
        varchar source_type
        bigint grn_id FK
        date return_date
        decimal total_amount
        bigint created_by FK
    }
    vendor_return_items {
        bigint id PK
        bigint vendor_return_id FK
        bigint grn_item_id FK
        bigint product_id FK
        int quantity
        decimal unit_cost
        decimal subtotal
    }

    vendors ||--o{ purchase_orders : "vendor_id"
    vendors ||--o{ grns : "vendor_id"
    vendors ||--o{ vendor_returns : "vendor_id"
    purchase_orders ||--|{ purchase_order_items : "purchase_order_id"
    purchase_orders ||--o| grns : "purchase_order_id"
    purchase_order_items |o--o{ grn_items : "purchase_order_item_id"
    grns ||--|{ grn_items : "grn_id"
    grns |o--o{ vendor_returns : "grn_id"
    grn_items |o--o{ vendor_return_items : "grn_item_id"
    direct_purchases ||--|{ direct_purchase_items : "direct_purchase_id"
    vendor_returns ||--|{ vendor_return_items : "vendor_return_id"
    products ||--o{ purchase_order_items : "product_id"
    products ||--o{ grn_items : "product_id"
    products ||--o{ direct_purchase_items : "product_id"
    products ||--o{ vendor_return_items : "product_id"
```

### 2.3 Penjualan POS, Void, Retur Pembeli, & Barang Titipan

```mermaid
erDiagram
    vendors {
        bigint id PK
        varchar type
        varchar name
    }
    products {
        bigint id PK
        varchar code UK
        varchar name
        varchar ownership_type
        decimal consignment_price
        decimal selling_price
        int stock
    }
    consignment_receipts {
        bigint id PK
        varchar receipt_number UK
        bigint consignor_id FK
        date received_date
        bigint received_by FK
    }
    consignment_receipt_items {
        bigint id PK
        bigint consignment_receipt_id FK
        bigint product_id FK
        int quantity
        decimal consignment_price
        decimal selling_price
    }
    consignment_returns {
        bigint id PK
        varchar return_number UK
        bigint consignor_id FK
        date return_date
        varchar reason_type
        bigint processed_by FK
    }
    consignment_return_items {
        bigint id PK
        bigint consignment_return_id FK
        bigint product_id FK
        int quantity
        decimal consignment_price
    }
    sales {
        bigint id PK
        varchar receipt_number UK
        timestamp sold_at
        bigint cashier_id FK
        decimal subtotal
        decimal total_discount
        decimal grand_total
        varchar payment_method
        varchar status
        bigint voided_by FK
    }
    sale_items {
        bigint id PK
        bigint sale_id FK
        bigint product_id FK
        varchar ownership_type
        bigint consignor_id FK
        int quantity
        int returned_quantity
        decimal selling_price
        decimal cost_price
        decimal consignment_price
        decimal net_total
        bigint consignment_settlement_id FK
        boolean is_consignment_settled
    }
    customer_returns {
        bigint id PK
        varchar return_number UK
        bigint sale_id FK
        timestamp return_date
        decimal total_refund_amount
        bigint processed_by FK
    }
    customer_return_items {
        bigint id PK
        bigint customer_return_id FK
        bigint sale_item_id FK
        bigint product_id FK
        varchar ownership_type
        bigint consignor_id FK
        int quantity
        boolean is_resellable
        decimal unit_refund_amount
        decimal refund_subtotal
        decimal unit_cost
        decimal consignment_price
    }
    consignment_settlements {
        bigint id PK
        varchar settlement_number UK
        bigint consignor_id FK
        date period_start
        date period_end
        decimal gross_payable
        decimal return_deduction
        decimal prior_period_adjustment
        decimal net_payable
        varchar status
        timestamp paid_at
    }
    consignment_settlement_items {
        bigint id PK
        bigint consignment_settlement_id FK
        varchar item_type
        bigint sale_item_id FK
        bigint customer_return_item_id FK
        bigint product_id FK
        int quantity
        decimal consignment_price
        decimal amount
    }
    consignment_adjustments {
        bigint id PK
        bigint consignor_id FK
        varchar source_type
        bigint sale_item_id FK
        bigint customer_return_item_id FK
        bigint original_settlement_id FK
        bigint applied_settlement_id FK
        int quantity
        decimal consignment_price
        decimal deduction_amount
        boolean is_applied
    }

    vendors ||--o{ consignment_receipts : "consignor_id"
    vendors ||--o{ consignment_returns : "consignor_id"
    vendors ||--o{ consignment_settlements : "consignor_id"
    vendors ||--o{ consignment_adjustments : "consignor_id"
    consignment_receipts ||--|{ consignment_receipt_items : "consignment_receipt_id"
    consignment_returns ||--|{ consignment_return_items : "consignment_return_id"

    sales ||--|{ sale_items : "sale_id"
    sales ||--o{ customer_returns : "sale_id"
    customer_returns ||--|{ customer_return_items : "customer_return_id"
    sale_items ||--o{ customer_return_items : "sale_item_id"

    consignment_settlements |o--o{ sale_items : "consignment_settlement_id"
    consignment_settlements ||--|{ consignment_settlement_items : "consignment_settlement_id"
    sale_items |o--o{ consignment_settlement_items : "sale_item_id"
    customer_return_items |o--o{ consignment_settlement_items : "customer_return_item_id"
    sale_items ||--o{ consignment_adjustments : "sale_item_id"
    customer_return_items |o--o{ consignment_adjustments : "customer_return_item_id"
    consignment_settlements ||--o{ consignment_adjustments : "original / applied"

    products ||--o{ consignment_receipt_items : "product_id"
    products ||--o{ consignment_return_items : "product_id"
    products ||--o{ sale_items : "product_id"
    products ||--o{ customer_return_items : "product_id"
    products ||--o{ consignment_settlement_items : "product_id"
```

---

## 3. Ringkasan Tabel, Kardinalitas, & Aturan Integritas

| Kelompok | Tabel | Kardinalitas & Constraint Penting |
| :--- | :--- | :--- |
| **Autentikasi & Role** | `users` | `role` (`admin_kasir` / `pemilik`), `is_active` (nonaktif, tidak dihapus bila sudah bertransaksi). |
| **Master** | `vendors`, `categories`, `products` | `vendors.type` (`vendor` / `penitip`). `products.ownership_type` memisahkan stok & mutasi `kopma` vs `titipan`. `products.stock` bertipe unsigned integer (`>= 0`). |
| **Pembelian Vendor** | `purchase_orders`, `purchase_order_items`, `grns`, `grn_items` | Relasi `purchase_orders` -> `grns` adalah **1:1** (`grns.purchase_order_id` unik). Kombinasi `(vendor_id, delivery_note_number)` dan `(vendor_id, invoice_number)` unik pada `grns`. |
| **Pembelian Langsung & Retur Vendor** | `direct_purchases`, `direct_purchase_items`, `vendor_returns`, `vendor_return_items` | `direct_purchases` menyimpan `seller_name` tanpa wajib FK ke `vendors`. `vendor_returns.source_type` membedakan retur `grn_qc_failed` (tidak ubah stok) dan `stock` (mengurangi stok). |
| **Stok & Opname** | `stock_movements`, `manual_stock_outs`, `stock_opnames`, `stock_opname_items` | `stock_movements` menyimpan salinan `ownership_type`, saldo sebelum/sesudah, dan link polimorfik ke dokumen asal. Pada `stock_opname_items`, kombinasi `(stock_opname_id, product_id)` unik. |
| **POS, Void, & Retur Pembeli** | `sales`, `sale_items`, `customer_returns`, `customer_return_items` | `sale_items` menyimpan salinan `cost_price` (HPP Kopma) dan `consignment_price` (harga setor titipan) saat transaksi, serta `returned_quantity` dan `is_consignment_settled`. |
| **Barang Titipan & Setoran** | `consignment_receipts`, `consignment_receipt_items`, `consignment_returns`, `consignment_return_items`, `consignment_settlements`, `consignment_settlement_items`, `consignment_adjustments` | Baris penjualan titipan yang masuk setoran lunas dikunci (`is_consignment_settled = true`). Jika terjadi void/retur pembeli setelah periode lunas, dicatat di `consignment_adjustments` untuk memotong setoran berikutnya. |
| **Notifikasi** | `low_stock_notifications` | Dipicu otomatis untuk barang `kopma` ketika `stock <= min_stock` (`status = active`) dan ditutup (`resolved`) saat stok kembali di atas `min_stock`. |
