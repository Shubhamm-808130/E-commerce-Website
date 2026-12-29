# Laddoo E-Commerce Project: ER Diagram & Data Flow Diagrams (DFD)

This document details the complete Entity-Relationship (ER) model and Data Flow Diagrams (DFD) for the Laddoo E-Commerce web application.

---

## 1. Entity-Relationship (ER) Diagram
The ER diagram below represents the exact relational schema of the database (`laddoo.sql`), detailing primary keys (PK), foreign keys (FK), column attributes, and table relationships.

```mermaid
erDiagram
    users {
        int id PK
        varchar name
        varchar email
        varchar mobile
        varchar password
        text address
        varchar image
        varchar reset_token
        datetime reset_token_expire
        varchar gender
        tinyint has_spun
        tinyint is_verified
        varchar verification_otp
        datetime deleted_at
        timestamp created_at
    }

    products {
        int id PK
        int category_id FK
        varchar name
        decimal price
        text description
        varchar image
        varchar image2
        varchar image3
        varchar image4
        int stock
        timestamp created_at
    }

    categories {
        int id PK
        varchar name
        text description
        varchar image
        tinyint status
        timestamp created_at
    }

    orders {
        int order_id PK
        int user_id FK
        decimal total_amount
        varchar payment_method
        varchar payment_status
        varchar order_status
        varchar transaction_id
        varchar address
        varchar mobile
        datetime payment_date
        varchar coupon_code
        decimal discount_amount
        varchar courier_name
        varchar tracking_id
        varchar tracking_url
        timestamp order_date
    }

    order_addresses {
        int id PK
        int order_id FK
        varchar name
        varchar mobile
        text address
        varchar city
        varchar state
        varchar pincode
    }

    order_items {
        int id PK
        int order_id FK
        int product_id FK
        decimal price
        int quantity
        decimal weight_multiplier
    }

    cart {
        int id PK
        int user_id FK
        int product_id FK
        int quantity
    }

    favorites {
        int id PK
        int user_id FK
        int product_id FK
        timestamp created_at
    }

    coupons {
        int id PK
        varchar code
        varchar type
        decimal discount_value
        decimal min_order_amount
        date start_date
        date expiry_date
        tinyint status
        timestamp created_at
    }

    user_coupons {
        int id PK
        int user_id FK
        int coupon_id FK
        varchar coupon_code
        datetime expires_at
        tinyint is_used
        timestamp created_at
    }

    user_addresses {
        int id PK
        int user_id FK
        varchar pincode
        varchar state
        varchar city
        varchar house_no
        varchar road_name
        varchar landmark
        enum address_type
        tinyint is_default
    }

    visitor_logs {
        int id PK
        varchar session_id
        varchar ip_address
        varchar user_agent
        varchar page_url
        int user_id FK
        varchar referrer
        decimal latitude
        decimal longitude
        timestamp visited_at
    }

    reviews {
        int id PK
        int product_id FK
        int user_id FK
        int rating
        text comment
        text reply
        tinyint status
        timestamp created_at
    }

    contact_inquiries {
        int id PK
        varchar name
        varchar email
        varchar mobile
        varchar subject
        text message
        tinyint status
        text reply
        timestamp created_at
    }

    allowed_states {
        int id PK
        varchar state_name
        tinyint status
    }

    admin {
        int id PK
        varchar username
        varchar password
        varchar email
    }

    admin_password_resets {
        int id PK
        varchar username
        varchar token
        datetime expires_at
        timestamp created_at
    }

    sliders {
        int id PK
        varchar title
        varchar image
        varchar link
        tinyint status
        int display_order
    }

    %% Relationships
    categories ||--o{ products : "contains"
    users ||--o{ orders : "places"
    users ||--o{ cart : "owns"
    users ||--o{ favorites : "adds"
    users ||--o{ user_addresses : "registers"
    users ||--o{ user_coupons : "claims"
    users ||--o{ visitor_logs : "records"
    users ||--o{ reviews : "writes"
    products ||--o{ cart : "added_to"
    products ||--o{ favorites : "saved_in"
    products ||--o{ order_items : "sold_in"
    products ||--o{ reviews : "rated_in"
    orders ||--|| order_addresses : "delivered_to"
    orders ||--o{ order_items : "contains"
    coupons ||--o{ user_coupons : "generates"
```

---

## 2. Data Flow Diagram (DFD)

### Level 0 DFD (Context Diagram)
The Context Diagram defines the system boundaries and the data exchanges between the core external entities (Customer and Admin) and the Laddoo E-Commerce System.

```mermaid
graph TD
    %% Entities
    C[Customer / Visitor]
    A[Admin / Merchant]
    
    %% System Boundary
    S((0.0 Laddoo E-Commerce System))
    
    %% Customer Data Flows
    C -->|Browse Requests, Search Query| S
    C -->|Auth Credentials, Verification OTP| S
    C -->|Order Checkout Details, UPI Payments| S
    C -->|Coupon Codes, Reviews & Inquiries| S
    C -->|GPS Geolocation Approvals| S
    
    S -->|Product Catalog, Search Suggestions| S
    S -->|Order Confirmation Bills, Invoices| C
    S -->|Spin Wheel Coupons, Auth Status| C
    
    %% Admin Data Flows
    A -->|Product & Category Catalog CRUD| S
    A -->|Allowed Pincode Lists, Discount Coupons| S
    A -->|Order Dispatches & Courier Tracking IDs| S
    A -->|Review Moderation Actions| S
    
    S -->|Sales KPI Charts & Reports| A
    S -->|Real-Time Visitor Log Sheets| A
    S -->|Customer Inquiry Feeds| A
```

---

### Level 1 DFD (Process Level)
The Level 1 Data Flow Diagram breaks down the context diagram into specific functional subprocesses and database storage sinks (data stores).

```mermaid
graph TD
    %% Entities
    Customer[Customer]
    Admin[Admin]
    
    %% Data Stores
    D1[(D1: Users DB)]
    D2[(D2: Products & Catalog DB)]
    D3[(D3: Orders & Addresses DB)]
    D4[(D4: Coupons DB)]
    D5[(D5: Visitor Logs DB)]
    D6[(D6: Inquiries & Reviews DB)]

    %% Processes
    P1((1.0 User Auth & OTP Verification))
    P2((2.0 Search & Catalog Engine))
    P3((3.0 Cart & Wishlist Manager))
    P4((4.0 Coupon & Spin Wheel engine))
    P5((5.0 Pincode Check & Checkout))
    P6((6.0 Geolocation & Traffic Logger))
    P7((7.0 Store Catalog & Orders Admin))

    %% Data Flow details
    Customer -->|Registration, Login, OTP| P1
    P1 <-->|Read / Write credentials| D1
    P1 -->|Session authentication| Customer

    Customer -->|Product searches, list clicks| P2
    P2 <-->|Read catalog, categories| D2
    P2 -->|Search query matching suggestions| Customer

    Customer -->|Add/Remove items, update wishlist| P3
    P3 <-->|Read / Write cart items| D2
    P3 <-->|Save Favorites list| D1

    Customer -->|Spin wheel clicks, validates coupon| P4
    P4 <-->|Verify coupon validity / won states| D4
    P4 -->|Applies discount values| P3

    Customer -->|Provide shipping address, pay UPI| P5
    P5 <-->|Verify serviceable pincodes / state| D3
    P5 -->|Write order details & item logs| D3
    P5 -->|Generates invoices & bills| Customer

    Customer -->|Browser loaded signals, GPS coords| P6
    P6 -->|Save sessions, IP, Geolocation| D5

    Admin -->|CRUD Products, Categories, Coupons| P7
    Admin -->|Update tracking IDs & order status| P7
    P7 <-->|Moderate reviews & inquiries| D6
    P7 <-->|Manage products & coupons| D2
    P7 <-->|Manage orders| D3
    P7 -->|Read traffic charts & logs| D5
    P7 -->|Fetch statistics & sales| Admin
```
