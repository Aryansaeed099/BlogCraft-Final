# Database relationships
```mermaid
erDiagram
 USERS ||--o{ POSTS : writes
 USERS { 
 bigint id PK
 string email UK
 string password
 }
 POSTS {
 bigint id PK
 bigint user_id FK
 string title
 string category
 longtext content
 }
```
Users have many posts; each post belongs to one user. Deleting a user cascades to posts. Passwords and API token hashes are hidden from JSON.
