
<div align="center">

<sub>F R A G R A N C E &nbsp; / &nbsp; D E S I G N &nbsp; / &nbsp; E N G I N E E R I N G</sub>

# V E L O R A

### The essence of elegance. The art of digital commerce.

*A luxury fragrance e-commerce experience where cinematic storytelling meets thoughtful full-stack development.*

![PHP](https://img.shields.io/badge/PHP-171717?style=for-the-badge&logo=php&logoColor=D4B784)
![MySQL](https://img.shields.io/badge/MySQL-171717?style=for-the-badge&logo=mysql&logoColor=D4B784)
![JavaScript](https://img.shields.io/badge/JavaScript-171717?style=for-the-badge&logo=javascript&logoColor=D4B784)
![GSAP](https://img.shields.io/badge/GSAP-171717?style=for-the-badge&logo=gsap&logoColor=D4B784)
![Three.js](https://img.shields.io/badge/Three.js-171717?style=for-the-badge&logo=threedotjs&logoColor=D4B784)

**[Watch the cinematic showcase](https://www.linkedin.com/feed/update/urn:li:activity:7525239714996625408/) · [Explore the source](https://github.com/Naser-devops/Velora-Parfum)**

<sub>PERSONAL PORTFOLIO EDITION &nbsp; · &nbsp; NASER BADER</sub>

</div>

---

## 01 / The vision

VELORA explores a different approach to online fragrance retail: a storefront that communicates atmosphere, character and craftsmanship before a customer reaches the product details.

The experience combines a refined visual identity, scroll-driven motion and immersive WebGL effects with the familiar journeys of an e-commerce application. The aim is to make the technology feel invisible while keeping the product at the center of the experience.

## 02 / Experience highlights

| Experience | Description |
| :--- | :--- |
| **Cinematic storefront** | An editorial approach to fragrance presentation, with deliberate typography, visual rhythm and motion. |
| **Scroll-driven storytelling** | GSAP and ScrollTrigger connect visual transitions to the visitor's progression through the page. |
| **Three-dimensional visuals** | Three.js and WebGL effects add depth to the collection experience. |
| **Product discovery** | Collection browsing and dedicated product detail pages. |
| **Shopping journey** | Dedicated wishlist, cart, checkout and order pages. |
| **Customer accounts** | Registration, login, account management and password-related flows represented in the application. |
| **Administration** | A dedicated administrative area, separate from the customer-facing storefront. |
| **Responsive design** | Layouts designed to adapt to desktop, tablet and mobile screens. |

<div align="center">

**DISCOVER &nbsp; → &nbsp; EXPLORE &nbsp; → &nbsp; SELECT &nbsp; → &nbsp; CHECKOUT**

[View the original project video ↗](https://www.linkedin.com/feed/update/urn:li:activity:7525239714996625408/)

</div>

---

## 03 / Engineering behind the experience

VELORA brings together two complementary concerns: the expressive presentation layer and the commerce application beneath it.

```mermaid
flowchart TD
    A[Customer-facing storefront] --> B[PHP application pages]
    A --> C[JavaScript interaction layer]
    C --> D[GSAP / ScrollTrigger]
    C --> E[Three.js / WebGL]
    B --> F[Actions and application logic]
    F --> G[MySQL data layer]
    H[Administrative area] --> F
```

*Conceptual architecture overview, not an exhaustive runtime or infrastructure diagram.*

| Layer | Technologies |
| :--- | :--- |
| Frontend | HTML5, CSS3, JavaScript |
| Motion | GSAP, ScrollTrigger |
| 3D rendering | Three.js, WebGL |
| Backend | PHP |
| Data | MySQL |
| Dependency management | Composer |
| API development resources | API directory, Postman resources |

The repository also declares Composer dependencies for PHPMailer, Google API Client, Stripe PHP and Twilio. These are integration dependencies; their presence does not establish that every external service is configured or operating in a deployed environment.

## 04 / Project structure

```text
Velora-Parfum/
├── actions/              # Application actions
├── admin/                # Administrative area
├── api/                  # API-related files
├── assets/               # Frontend assets
├── classes/              # PHP classes
├── config/               # Configuration
├── core/                 # Core application code
├── database/             # Database resources
├── docs/                 # Documentation
├── includes/             # Shared PHP includes
├── postman/              # API development resources
├── src/                  # Additional source code
├── uploads/products/     # Product media
├── index.php             # Storefront entry point
├── products.php          # Product collection
├── product.php           # Product details
├── wishlist.php          # Wishlist
├── cart.php              # Shopping cart
├── checkout.php          # Checkout
├── order.php             # Order page
├── account.php           # Customer account
├── login.php             # Sign-in
├── register.php          # Registration
└── composer.json         # PHP dependencies
```

---

## 05 / Getting started

### Requirements

- A local PHP environment with Composer
- MySQL or a compatible database environment
- A modern browser with WebGL support for the 3D presentation

### Hosting configuration

Use PHP with PDO MySQL and a dedicated MySQL or MariaDB database. Export the variables listed in `.env.example` through your hosting control panel or PHP process environment. The application reads process variables with `getenv()`; it does not load an `.env` file automatically. Use a least-privileged database user and keep its password in the host's secret settings. Import `database/schema.sql` into the database and add synthetic catalog records before a public demo.

Keep the Composer vendor directory, configuration files, SQL schema, development tools, and documentation outside the publicly accessible paths in your web server configuration. Keep SMTP credentials and OAuth configuration on the server. Enable Stripe integrations only with test credentials for a portfolio demo. The PHP application requires a server runtime and a database, so GitHub Pages can host its documentation only.

The included [visual QA screenshots](docs/visual-qa/) show the original browser QA capture. For a fresh installation, verify catalog access, login and registration, cart and checkout against an isolated database before sharing a demo.

### Local setup

```bash
git clone https://github.com/Naser-devops/Velora-Parfum.git
cd Velora-Parfum
composer install
```

1. Inspect `config/` for the required local application and database settings.
2. Create a local database and use the resources in `database/` to initialize it, following any project-specific instructions.
3. Configure the application in a local PHP web server. If using Apache/XAMPP, place the project in the configured document root and open it through `localhost`.
4. Configure any optional external services with your own development credentials only, if required by the relevant feature.

For a basic local PHP server, run from the project root:

```bash
php -S 127.0.0.1:8000
```

Open `http://127.0.0.1:8000` in your browser. Depending on the application's configuration and routing requirements, an Apache-based environment may be needed instead.

> Keep credentials outside version control. Use sandbox or test credentials for integrations. The repository is presented as a portfolio project; production readiness and live payment processing are not asserted here.

## 06 / Design philosophy

- **Luxury through restraint:** intentional spacing, a refined palette and focused product imagery.
- **Motion with purpose:** transitions that support discovery rather than distract from it.
- **Depth through interaction:** WebGL as a storytelling tool, not a substitute for usable interfaces.
- **Engineering with intent:** an application structure that separates storefront concerns from administrative functionality.

## 07 / Portfolio notes

This repository presents my personal VELORA edition as part of my software development portfolio. It demonstrates my approach to combining creative frontend work with PHP-based commerce features.

The cinematic showcase is available through the linked LinkedIn video. A public live deployment, automated test results and measured performance scores are not asserted in this README.

---

<div align="center">

### Designed to be felt. Engineered to be explored.

**NASER BADER**

Full-Stack Developer · Creative Frontend · Cloud & Web Security

[![GitHub](https://img.shields.io/badge/GitHub-171717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/Naser-devops)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-171717?style=for-the-badge&logoColor=white)](https://www.linkedin.com/in/naser-cloud/)

<sub>V E L O R A &nbsp; — &nbsp; W H E R E &nbsp; L U X U R Y &nbsp; M E E T S &nbsp; T E C H N O L O G Y</sub>

</div>
