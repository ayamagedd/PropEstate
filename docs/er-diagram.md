# PropEstate — Entity-Relationship Diagram

Rendered with Mermaid. Paste the block into any Mermaid live-editor
(https://mermaid.live) or a Mermaid-capable Markdown viewer to see the diagram.

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email
        string password
        string phone
        boolean is_admin
        boolean is_active
        string role
        timestamps timestamps
    }

    AGENTS {
        bigint id PK
        bigint user_id FK
        string agency_name
        string license_number
        string phone
        json   coverage_areas
        int    total_sales
        decimal total_revenue
        decimal conversion_rate
        int    active_listings
    }

    PROPERTIES {
        bigint id PK
        bigint user_id FK
        string slug
        string title
        text   description
        decimal price
        int    bedrooms
        int    bathrooms
        int    area_sqft
        string property_type
        string listing_type
        string status
        text   rejection_notes
        string address
        decimal latitude
        decimal longitude
        int    year_built
        string virtual_tour_url
        string floor_plan_url
        boolean is_featured
        datetime approved_at
        int    views_count
        softDeletes deleted_at
    }

    AMENITIES {
        bigint id PK
        string name
    }

    PROPERTY_AMENITY {
        bigint property_id FK
        bigint amenity_id FK
    }

    LEADS {
        bigint id PK
        bigint property_id FK
        bigint user_id FK
        string buyer_name
        string buyer_email
        string buyer_phone
        text   notes
        decimal offered_price
        enum   status "new|contacted|viewing|negotiation|closed|lost"
        datetime contacted_at
        datetime closed_at
    }

    TASKS {
        bigint id PK
        bigint lead_id FK
        bigint user_id FK
        string title
        text   description
        date   due_date
        string status
        datetime completed_at
    }

    FAVORITES {
        bigint id PK
        bigint user_id FK
        bigint property_id FK
    }

    REVIEWS {
        bigint id PK
        bigint user_id FK
        bigint property_id FK
        int    rating
        text   comment
        boolean is_approved
    }

    PROPERTY_VISITS {
        bigint id PK
        bigint user_id FK
        bigint property_id FK
        datetime scheduled_at
        string status
    }

    RECENTLY_VIEWED {
        bigint id PK
        bigint user_id FK
        bigint property_id FK
        datetime viewed_at
    }

    PROPERTY_REPORTS {
        bigint id PK
        bigint user_id FK
        bigint property_id FK
        string reason
        text   details
        string status
    }

    MEDIA {
        bigint id PK
        string model_type
        bigint model_id
        string collection_name
        string file_name
        string mime_type
        int    size
    }

    USERS ||--o| AGENTS              : "has profile"
    USERS ||--o{ PROPERTIES          : "owns"
    USERS ||--o{ LEADS               : "receives"
    USERS ||--o{ TASKS               : "owns"
    USERS ||--o{ FAVORITES           : "marks"
    USERS ||--o{ REVIEWS             : "writes"
    USERS ||--o{ PROPERTY_VISITS     : "schedules"
    USERS ||--o{ RECENTLY_VIEWED     : "tracks"
    USERS ||--o{ PROPERTY_REPORTS    : "files"

    PROPERTIES ||--o{ LEADS              : "generates"
    PROPERTIES ||--o{ FAVORITES          : "favorited by"
    PROPERTIES ||--o{ REVIEWS            : "reviewed by"
    PROPERTIES ||--o{ PROPERTY_VISITS    : "visited via"
    PROPERTIES ||--o{ RECENTLY_VIEWED    : "viewed via"
    PROPERTIES ||--o{ PROPERTY_REPORTS   : "reported via"
    PROPERTIES ||--o{ MEDIA              : "gallery"

    PROPERTIES }o--o{ AMENITIES : "PROPERTY_AMENITY"

    LEADS ||--o{ TASKS : "follow-up"
```

## Key relationships

- **User → Agent**: 1-to-0/1.  A user becomes an agent once their application
  is approved (`users.agent_application` + `agents` row created).
- **Property → User (owner)**: every property has exactly one owning agent.
- **Property → Lead**: leads carry a denormalised `user_id` (the listing
  agent) so dashboards can scope by agent without an extra join.
- **Property ↔ Amenity**: many-to-many via `property_amenity`.
- **Media**: Spatie polymorphic table; only `gallery` collection is used today.
