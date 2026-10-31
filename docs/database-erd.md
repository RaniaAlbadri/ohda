# Ohda — Database Relationships

This document describes the application's nine domain tables.
Laravel infrastructure tables, such as sessions, jobs, and cache, are omitted.

## 1. Equipment and Borrowing

```mermaid
erDiagram
    direction TB

    users ||--o{ items : owns
    categories ||--o{ items : classifies
    items ||--o{ item_images : has
    items ||--o{ borrow_requests : receives
    users ||--o{ borrow_requests : submits

    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar role
        varchar status
    }

    categories {
        bigint id PK
        varchar name
        varchar slug UK
        boolean is_active
    }

    items {
        bigint id PK
        bigint owner_id FK
        bigint category_id FK
        varchar name
        varchar condition
        varchar status
        smallint max_borrow_days
        timestamp hidden_at
    }

    item_images {
        bigint id PK
        bigint item_id FK
        varchar path
        int sort_order
    }

    borrow_requests {
        bigint id PK
        bigint item_id FK
        bigint borrower_id FK
        date start_date
        date end_date
        varchar status
    }
```

A member may own equipment and borrow other members' equipment.
Each listing represents one physical item.

## 2. Handovers, Reviews, and Request History

```mermaid
erDiagram
    direction TB

    borrow_requests ||--o{ handover_records : records
    users ||--o{ handover_records : performs
    borrow_requests ||--o| reviews : receives
    borrow_requests ||--o{ request_events : tracks
    users |o--o{ request_events : initiates

    borrow_requests {
        bigint id PK
        varchar status
    }

    users {
        bigint id PK
        varchar name
    }

    handover_records {
        bigint id PK
        bigint borrow_request_id FK
        bigint recorded_by FK
        varchar type
        varchar condition
        text notes
        timestamp occurred_at
    }

    reviews {
        bigint id PK
        bigint borrow_request_id FK, UK
        tinyint rating
        text comment
    }

    request_events {
        bigint id PK
        bigint borrow_request_id FK
        bigint actor_id FK
        varchar event_type
        varchar from_status
        varchar to_status
        text note
    }
```

`request_events.actor_id` is nullable for system actions or deleted actors.

A review's author and equipment are obtained through its borrowing request.
They are not duplicated in the reviews table.

## 3. Administrative Actions

```mermaid
erDiagram
    direction TB

    users |o--o{ admin_actions : performs
    users |o--o{ admin_actions : is_target_of
    items |o--o{ admin_actions : is_target_of

    users {
        bigint id PK
        varchar name
        varchar role
    }

    items {
        bigint id PK
        varchar name
    }

    admin_actions {
        bigint id PK
        bigint admin_id FK
        bigint item_id FK
        bigint target_user_id FK
        varchar target_user_name
        varchar action
        text reason
        timestamp created_at
    }
```

Equipment moderation uses `item_id`.
Account moderation uses `target_user_id` and stores a name snapshot.

Both target columns are nullable in the database. The application selects
the appropriate target when recording an action; the database does not
enforce an exclusive-target constraint.

## Database Constraints

| Constraint | Purpose |
|---|---|
| Unique `users.email` | Prevent duplicate email addresses |
| Unique `categories.slug` | Provide a unique category identifier |
| Unique `(item_images.item_id, sort_order)` | Prevent duplicate image positions within one item |
| Unique `(handover_records.borrow_request_id, type)` | Prevent duplicate records of the same handover type |
| Unique `reviews.borrow_request_id` | Allow at most one review per request |
| Foreign keys | Ensure referenced records exist |

Allowed handover types and the 1–5 rating range are validated by the application.
They are not enforced by CHECK constraints in the current schema.

## Deletion Behavior

| Relationship | Database behavior |
|---|---|
| Item → images | Image rows cascade on item deletion |
| User → request event actor | Actor reference becomes NULL |
| User → administrative actor or target | User reference becomes NULL |
| Other declared foreign keys | Referenced records cannot be deleted while dependent rows exist |

Cascading image rows does not automatically remove image files from storage.

## Important Indexes

| Table | Columns | Intended use |
|---|---|---|
| `items` | `status, category_id` | Catalog filtering |
| `borrow_requests` | `item_id, status, start_date, end_date` | Reservation conflict lookup |
| `borrow_requests` | `borrower_id, status` | Member borrowing lists |
| `request_events` | `borrow_request_id, created_at` | Request history |
| `admin_actions` | `item_id, created_at` | Equipment moderation history |

## Rules Enforced by Laravel

- Ownership and administrator authorization.
- Active-account restrictions.
- Date validation and maximum borrowing duration.
- Reservation overlap checks.
- Valid request-state transitions.
- Review eligibility after completion.
- Restrictions on suspension and equipment archival.

The indexes support queries but do not independently prevent overlapping
reservations. Approval uses application checks and item-row locking.

### Handover timestamps

The `handover_records.occurred_at` column defaults to the current
timestamp when inserting a record. It does not automatically change
when the record is updated, preserving the recorded handover time.

A follow-up migration should remove this automatic-update behavior so that
the physical handover time remains stable.
