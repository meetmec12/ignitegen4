# Roadmap

## v1.0.0 — Foundation
- [x] Repository scaffold (Composer, Node/Vite, folder structure)
- [x] SchemaReader (MySQL tables, columns, foreign keys)
- [x] CodeGenerator with custom block preservation
- [x] ModelGenerator, ControllerGenerator, ViewGenerator, MigrationGenerator
- [x] Bootstrap 5 theme engine (default, dark, minimal)
- [x] PHPMailer integration
- [x] IgniteGen web UI (dashboard, generate, tables, theme, custom pages)
- [x] CI4 Shield authentication
- [x] Docs (architecture, code-generator, theme-engine, database-engine)

## v1.1.0 — Generator Improvements
- [ ] Field-level configuration (labels, input types, validation rules, display/hide)
- [ ] Relationship support (FK → dropdown or lookup)
- [ ] Search and filter generation on List page
- [ ] Export to CSV/Excel on List page
- [ ] Spark CLI commands for generation without the web UI

## v1.2.0 — Auth and Permissions
- [ ] Role-based access control on generated pages
- [ ] Per-table permission matrix (view/add/edit/delete per role)
- [ ] CI4 Shield group integration

## v1.3.0 — Advanced Features
- [ ] File upload field type
- [ ] Image thumbnail generation
- [ ] Audit log (who changed what, when)
- [ ] Soft delete support
- [ ] API endpoint generation (JSON responses alongside HTML pages)

## v2.0.0 — Multi-database and Architecture Updates
- [ ] PostgreSQL driver support
- [ ] SQLite driver support
- [ ] Multi-connection project support
- [ ] Plugin/extension system for community generators
