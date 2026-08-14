# UML Diagrams for Retool FYP Thesis

Document-kan wuxuu ka kooban yahay 4-ta **UML Diagrams** ee ugu muhiimsan oo loogu talagalay buuggaaga qalin-jabinta (Final Year Project Report) ee mashruuca **Retool**. Waxaad toos uga copay-gareyn kartaa ama uga isticmaali kartaa buuggaaga FYP.

---

## 1. Use Case Diagram (Nidaamka Adeegsiga Nidaamka)

Diagram-kan wuxuu muujinayaa jilaayaasha (Actors) nidaamka oo kala ah **Ardayga (Student/User)** iyo **Admin-ka**, iyo shaqooyinka uu mid kastaa nidaamka ka qaban karo.

```mermaid
graph TD
    subgraph Retool System
        UC1[Register & Account Request]
        UC2[Login & Authentication]
        UC3[Browse & Search Ads]
        UC4[Post Used Item / Ad]
        UC5[Chat with Seller / Buyer]
        UC6[Subscribe via EVC Plus]
        UC7[Verify Student Account]
        UC8[Approve / Hide Ads]
        UC9[Manage Home Banners]
        UC10[View Payments & Subscriptions]
    end

    Student((Ardayga / User)) --> UC1
    Student --> UC2
    Student --> UC3
    Student --> UC4
    Student --> UC5
    Student --> UC6

    Admin((Maamulaha / Admin)) --> UC7
    Admin --> UC8
    Admin --> UC9
    Admin --> UC10
```

---

## 2. Sequence Diagram (Nidaamka Lacag-bixinta EVC Plus)

Diagram-kan wuxuu muujinayaa taariikh-xiriirka (sequence flow) waqtiga tooska ah ee dhexmaraya Ardayga, Flutter App-ka, PHP Backend API, WaafiPay Gateway, iyo MySQL Database-ka marka lacagta EVC Plus lagu bixinayo:

```mermaid
sequenceDiagram
    autonumber
    actor Student as Ardayga (User)
    participant App as Flutter Mobile App
    participant API as PHP API (api_subscribe.php)
    participant Waafi as WaafiPay API Gateway
    participant DB as MySQL Database (ads)

    Student->>App: 1. Geli Nambarka EVC Plus & Click Subscribe
    App->>API: 2. POST Request (user_id, phone)
    Note over API: Format Phone (252XXXXXXXXX) & Validate Input
    API->>Waafi: 3. cURL POST JSON Request (API_PURCHASE, Amount)
    Waafi->>Student: 4. USSD Popup Screen ("Geli PIN-ka EVC Plus...")
    Student->>Waafi: 5. Geli PIN-ka Sirta ah ee EVC
    Waafi-->>API: 6. Response Code: 200 (Transaction APPROVED, Txn_ID)
    Note over API: Verify Response & Set Expiry Date (+1 Year)
    API->>DB: 7. INSERT / UPDATE tbl_subscriptions (status = 'active')
    DB-->>API: 8. Confirm Record Saved
    API-->>App: 9. JSON Response (success: true, txn_id)
    App-->>Student: 10. Show Success Dialog & Unlock Featured Ads
```

---

## 3. Entity-Relationship / Class Diagram (Hab-dhismeedka Data-da)

Diagram-kan wuxuu muujinayaa qaab-dhismeedka koodhka kalasada (Classes) iyo miisaska Database-ka MySQL (`ads`) ee Retool iyo xiriirka ka dhexeeeya (Relationships):

```mermaid
classDiagram
    class User {
        +int id
        +string uname
        +string email
        +string pass
        +string phone
        +int is_verified
        +int status
        +login()
        +register()
    }

    class Ad {
        +int aid
        +string ads_title
        +int price
        +string description
        +string featured_img
        +int cat_id
        +int users
        +int ads_status
        +int approve
        +createAd()
        +updateAd()
    }

    class Category {
        +int cid
        +string cat_name
        +string cat_img
        +getCategories()
    }

    class Subscription {
        +int sub_id
        +int user_id
        +string phone
        +string txn_id
        +decimal amount
        +datetime expiry_date
        +string status
        +activateSub()
    }

    class Message {
        +int id
        +int sender_id
        +int receiver_id
        +string message
        +datetime created_at
        +sendMessage()
    }

    User "1" -- "0..*" Ad : Posts
    Category "1" -- "0..*" Ad : Contains
    User "1" -- "0..1" Subscription : Owns
    User "1" -- "0..*" Message : Sends
```

---

## 4. System Architecture Diagram (Qaab-dhismeedka Nidaamka)

Diagram-kan wuxuu muujinayaa 4-ta dabaqadood (Layers) ee uu mashruuca Retool ku fadhiyo:

```mermaid
graph LR
    subgraph Presentation Layer
        A[Flutter Mobile App - Android/iOS]
    end

    subgraph Transport Layer
        B[RESTful JSON APIs over HTTP/HTTPS]
    end

    subgraph Application Server Layer
        C[Apache Web Server]
        D[PHP Backend Scripts - api/]
    end

    subgraph Data & External Integration Layer
        E[(MySQL Database - ads)]
        F[WaafiPay EVC Plus Gateway]
    end

    A <--> B
    B <--> C
    C <--> D
    D <--> E
    D <--> F
```
