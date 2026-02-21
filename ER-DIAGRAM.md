# Entity-Relationship Diagram

Database schema derived from all migration files.

## Mermaid ER Diagram

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    roles {
        bigint id PK
        string name UK
        string slug UK
        string description
        timestamp created_at
        timestamp updated_at
    }

    permissions {
        bigint id PK
        string name UK
        string slug UK
        string description
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint id PK
        string name
        string slug UK
        text description
        timestamp created_at
        timestamp updated_at
    }

    role_user {
        bigint id PK
        bigint role_id FK
        bigint user_id FK
        timestamp created_at
        timestamp updated_at
    }

    permission_role {
        bigint id PK
        bigint permission_id FK
        bigint role_id FK
        timestamp created_at
        timestamp updated_at
    }

    posts {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        string title
        string slug UK
        text excerpt
        longtext content
        enum status
        timestamp published_at
        timestamp created_at
        timestamp updated_at
    }

    password_reset_tokens {
        string email PK
        string token
        timestamp created_at
    }

    personal_access_tokens {
        bigint id PK
        bigint tokenable_id
        string tokenable_type
        string name
        string token UK
        text abilities
        timestamp last_used_at
        timestamp expires_at
        timestamp created_at
        timestamp updated_at
    }

    failed_jobs {
        bigint id PK
        string uuid UK
        text connection
        text queue
        longtext payload
        longtext exception
        timestamp failed_at
    }

    users ||--o{ role_user : has
    roles ||--o{ role_user : assigned_to
    users ||--o{ posts : authors
    categories ||--o{ posts : contains

    roles ||--o{ permission_role : has
    permissions ||--o{ permission_role : assigned_to

    users ||--o{ personal_access_tokens : "tokenable"
```

## Visual Diagram (alternative syntax)

```mermaid
erDiagram
    USERS ||--o{ ROLE_USER : "assigns"
    ROLES ||--o{ ROLE_USER : "assigned via"
    USERS ||--o{ POSTS : "authors"
    CATEGORIES ||--o{ POSTS : "categorizes"
    ROLES ||--o{ PERMISSION_ROLE : "grants"
    PERMISSIONS ||--o{ PERMISSION_ROLE : "granted via"

    USERS {
        id bigint PK
        name string
        email string UK
        email_verified_at timestamp
        password string
        remember_token string
        created_at timestamp
        updated_at timestamp
    }

    ROLES {
        id bigint PK
        name string UK
        slug string UK
        description string
        created_at timestamp
        updated_at timestamp
    }

    PERMISSIONS {
        id bigint PK
        name string UK
        slug string UK
        description string
        created_at timestamp
        updated_at timestamp
    }

    CATEGORIES {
        id bigint PK
        name string
        slug string UK
        description text
        created_at timestamp
        updated_at timestamp
    }

    ROLE_USER {
        id bigint PK
        role_id bigint FK
        user_id bigint FK
        created_at timestamp
        updated_at timestamp
    }

    PERMISSION_ROLE {
        id bigint PK
        permission_id bigint FK
        role_id bigint FK
        created_at timestamp
        updated_at timestamp
    }

    POSTS {
        id bigint PK
        user_id bigint FK
        category_id bigint FK
        title string
        slug string UK
        excerpt text
        content longtext
        status enum
        published_at timestamp
        created_at timestamp
        updated_at timestamp
    }

    PASSWORD_RESET_TOKENS {
        email string PK
        token string
        created_at timestamp
    }

    PERSONAL_ACCESS_TOKENS {
        id bigint PK
        tokenable_id bigint
        tokenable_type string
        name string
        token string UK
        abilities text
        last_used_at timestamp
        expires_at timestamp
        created_at timestamp
        updated_at timestamp
    }

    FAILED_JOBS {
        id bigint PK
        uuid string UK
        connection text
        queue text
        payload longtext
        exception longtext
        failed_at timestamp
    }
```

## Table Summary

| Table | Description |
|-------|-------------|
| `users` | Application users |
| `roles` | ACL roles |
| `permissions` | ACL permissions |
| `role_user` | Pivot: users ↔ roles (many-to-many) |
| `permission_role` | Pivot: roles ↔ permissions (many-to-many) |
| `categories` | Blog post categories |
| `posts` | Blog posts (author→user, category→category) |
| `password_reset_tokens` | Password reset flow |
| `personal_access_tokens` | API tokens (Sanctum, polymorphic) |
| `failed_jobs` | Failed queue jobs |

## Relationship Summary

- **users ↔ roles**: Many-to-many via `role_user`
- **roles ↔ permissions**: Many-to-many via `permission_role`
- **users → posts**: One-to-many (user authors posts)
- **categories → posts**: One-to-many (category has posts, optional)
- **personal_access_tokens**: Polymorphic (tokenable → typically User)
