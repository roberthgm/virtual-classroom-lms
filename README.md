# Virtual Classroom — Learning Management System

Educational management system for schools with four roles:
- **Admin:** full system, users and reports management.
- **Teacher:** courses, grades, attendance and assignments.
- **Student:** grades, assignments, materials and schedules.
- **Psychologist:** counseling sessions and appointments.

Includes ER diagram, data dictionary, relational model documentation and SQL scripts (`base_sistema.sql`, `aula_virtual_base.sql`).

## Run
1. Create the database from `aula_virtual_sistema_limpio.sql`.
2. Set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` (see `.env.example`).
3. Serve the folder with Apache/PHP or `php -S localhost:8000`.

## Stack
PHP · MySQL · JavaScript · Bootstrap

---
*Code comments, notebooks and reports are in Spanish. Spanish documentation: [README.es.md](README.es.md).*
