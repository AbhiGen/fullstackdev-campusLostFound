# 02. Methodology - Campus Lost Property Management System

## 1. Software Development Lifecycle (SDLC)
This project uses an **Incremental Software Development Lifecycle Model**. The application is designed and implemented in small, manageable phases (Modules), which enables:
- Rapid development of single, functional components.
- Direct validation of code and design at every step.
- Continuous addition of features (e.g., student register, logins, report tools, admin tools) without breaking the core landing structure.

```
                  ┌───────────────┐
                  │ Project Setup │ (Phase 1)
                  └───────┬───────┘
                          ▼
                  ┌───────────────┐
                  │   Home Page   │ (Phase 2 - Current)
                  └───────┬───────┘
                          ▼
                  ┌───────────────┐
                  │ Student Auth  │ (Phases 3-4)
                  └───────┬───────┘
                          ▼
                  ┌───────────────┐
                  │ Dashboards &  │ (Phases 5-11)
                  │ Core Features │
                  └───────────────┘
```

## 2. Frontend Methodology (HTML5 & CSS3)
- **Semantic Structure**: Using structural tags (`<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`) to construct clean, standardized HTML documents.
- **Design Tokens**: Standardizing key styles using CSS variables (`:root`) for color palette (Primary Blue `#2563EB`, background, etc.) and margins, enabling easy sitewide theme adjustments.
- **Flexbox & Grid Layouts**: Utilizing CSS Grid for responsive multi-column layouts (like the 3-column card grid on the Home Page) and CSS Flexbox for alignment inside the navbar, buttons, and individual cards.
- **Responsiveness**: Media queries are established at the `768px` threshold, wrapping the menu structure and shifting horizontal grids into single-column layouts for smartphones.

## 3. Backend Methodology (PHP & MySQL)
- **Modular Code**: Separating database configuration (`db.php`) from content logic.
- **Procedural Integration**: Standard PHP and MySQLi operations (e.g. `mysqli_connect`, `mysqli_query`) for clear database querying, suitable for lab examination and structured project demonstrations.
