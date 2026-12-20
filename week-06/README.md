# Week 06 — Database Design

## Topic
Relational database modeling, Entity-Relationship Diagrams (Crow's Foot notation), resolving 1:N, M:N, and self-referencing relationships, and applying First, Second, and Third Normal Form (1NF, 2NF, 3NF) in InnoDB schemas.

## Assignments
| Assignment | Folder | Demo Video |
|---|---|---|
| In-Class Exercise (A, B, C Bonus) | [exercise/](exercise/) | [Watch Demo](https://youtu.be/jvchEN76GgM) |
| Homework 06 — Online Bookstore ERD & Schema | [homework/](homework/) | [Watch Demo](https://youtu.be/pvufRsPZ1oA) |

## Key Takeaways
1. **3NF Elimination of Anomalies:** Removing partial dependencies (2NF) and transitive dependencies (3NF) ensures entities like instructors, publishers, and customers are stored once without update anomalies.
2. **Junction Tables for M:N:** Associative tables (`post_tags`, `book_authors`, `book_categories`) with composite primary keys cleanly model many-to-many relationships.
3. **Self-Referencing & Historical Columns:** Nullable `parent_id` keys handle category trees, while snapshot columns (`unit_price` in `order_items`) preserve historical accuracy when catalog prices change.
