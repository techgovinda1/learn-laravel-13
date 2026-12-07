# Week 3 — Database, Migrations, Eloquent, and Relationships

Move the project screens in `workspace-manager` from session-backed practice data to SQLite. Model workspace membership, projects, tasks, and comments, then measure the difference eager loading makes.

| Day | Topic | Practice outcome |
| --- | --- | --- |
| [1](day-01-database-schema-and-migrations.md) | Database design and migrations | Define the tables and foreign keys, then verify that a migration can roll back and reapply |
| [2](day-02-eloquent-models-casts-and-accessors.md) | Eloquent models, casts, and accessors | Move project CRUD to Eloquent and add a date cast and an overdue accessor |
| [3](day-03-eloquent-relationships.md) | Eloquent relationships | Connect workspace membership, projects, tasks, and comments in both directions where needed |
| [4](day-04-query-builder-and-advanced-relationships.md) | Query Builder and advanced relationships | Compare equivalent queries and explore through and polymorphic relationships |
| [5](day-05-factories-seed-data-and-eager-loading.md) | Factories, seed data, and eager loading | Seed a practice dataset and measure an N+1 query before and after eager loading |
| [6](day-06-review-and-eloquent-milestone.md) | Review and milestone | Demonstrate a database-backed project and explain the relationship and query-count results |

## Milestone checklist

- [ ] Apply the schema in dependency order and verify rollback on a disposable database.
- [ ] Create and edit a project through the existing browser screens and verify the database row.
- [ ] Retrieve a workspace’s members and projects, a project’s tasks, and a task’s comments.
- [ ] Record the query count before and after eager loading.

## Reading

- [Laravel migrations](https://laravel.com/docs/13.x/migrations)
- [Laravel Eloquent](https://laravel.com/docs/13.x/eloquent)
- [Laravel relationships](https://laravel.com/docs/13.x/eloquent-relationships)
- [Laravel Query Builder](https://laravel.com/docs/13.x/queries)
