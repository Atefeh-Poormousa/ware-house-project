# Ware-House

A sample backend built to demonstrate **Domain-Driven Design (DDD)** and clean architecture patterns in Laravel. It models a warehouse that can **sell** or **rent** products across multiple categories (currently **Furniture**: Living Room, Bedroom, Dining Room, Kitchen) — structured so a new category or a new selling type (e.g. Rental) can be added without touching existing code.

This repo contains two parts:

- **Infrastructure layer** — a `Vagrantfile` + Ansible provisioning that spins up a disposable VM with everything needed to run the project (no manual setup).
- **`project/`** — the Laravel 12 application itself, run via Docker Compose.

---

## 1. Spin up the environment (Vagrant + VirtualBox)

You don't need PHP, MySQL, nginx, or Docker installed on your machine — the `Vagrantfile` provisions all of it automatically inside a VM.

**Prerequisites:** [VirtualBox](https://www.virtualbox.org/) and [Vagrant](https://www.vagrantup.com/) installed on the host.

```bash
vagrant up
```

That single command will:

1. Boot an `ubuntu/jammy64` box named `ware-house-vm` on the private network `192.168.52.30`.
2. Sync the repo root to `/vagrant` and `./project` to `/var/www/backend` inside the VM.
3. Run Ansible (`provision/playbook.yml`) locally on the VM, which provisions:
   - **nginx** — installed and configured from `provision/roles/nginx/templates/default.conf.j2`.
   - **PHP 8.2** (+ common extensions: mbstring, xml, curl, mysql).
   - **Docker Engine + Compose plugin** — so the app itself can be run in containers inside the VM.

```bash
vagrant ssh          # log into the provisioned VM
cd /var/www/backend  # the project/ folder, synced from the host
```

From here, everything in section 3 (Docker commands) works exactly the same as it would on your host — the VM only exists to guarantee a consistent, reproducible environment. No application code runs during provisioning itself.

---

## 2. Project structure (DDD)

The Laravel skeleton stays as-is (`routes/`, `database/`, `config/`, …); the interesting part is `project/app`, split into DDD layers:

```
app/
├── Http/Controllers/          # Delivery layer — thin controllers, no business logic
│   └── InvoiceController.php
│
├── Application/                # Use-case orchestration layer
│   └── Invoice/
│       ├── Services/            # Orchestrates a use case end-to-end
│       │   ├── InvoiceService.php               (entry point: picks a format)
│       │   └── Formats/Sale/
│       │       ├── SaleInvoiceService.php        (the "sale" use case)
│       │       └── Furnitures/                   (one service per category)
│       │           ├── BedroomItemService.php
│       │           ├── KitchenItemService.php
│       │           ├── DiningRoomItemService.php
│       │           └── LivingRoomItemService.php
│       ├── Queries/             # Read-only data access (CQRS-style query objects)
│       │   └── GetOrdersItemQuery.php
│       ├── Resolver/            # Picks the right service for a given item
│       │   └── ItemServiceResolver.php
│       ├── Mapper/              # Maps a category type to its resolver rules
│       │   └── FurnitureServiceMapper.php
│       └── DTO/                 # Immutable data transfer objects
│           └── FinalDataDto.php
│
├── Domain/                      # Pure business rules — no framework, no I/O
│   └── Invoice/
│       ├── Contracts/            # Interfaces every category service must satisfy
│       │   └── ItemServiceInterface.php
│       ├── Base/                 # Shared skeleton logic
│       │   └── BaseStructureService.php
│       ├── Entities/Furniture/   # Domain entities with pricing/validation rules
│       │   ├── BedroomItems.php
│       │   ├── KitchenItems.php
│       │   ├── DiningRoomItems.php
│       │   └── LivingRoomItems.php
│       ├── Rules/                # Single-purpose business rules
│       │   └── TotalPriceRule.php
│       └── Enums/
│           └── CategoriesEnum.php
│
├── Infrastructure/               # Wiring / object construction
│   └── Invoice/Factories/
│       ├── InvoiceFormatFactory.php   (sale vs. rental)
│       └── CategoryTypeFactory.php    (Furniture vs. future categories)
│
└── Models/                       # Eloquent persistence models
    ├── Order.php / OrderItem.php
    ├── Product.php / Category.php (self-referencing parent/children)
    └── User.php
```

### Design patterns in use

- **Factory Method** — `InvoiceFormatFactory::factory()` and `CategoryTypeFactory::resolve()` construct the correct concrete service from a string key, without callers needing to know the concrete class. Adding "rental" or a new top-level category is a one-line `match()` addition.
- **Strategy (via predicate map)** — `FurnitureServiceMapper::itemsServiceTerm()` returns a `[ServiceClass::class => fn($item) => bool]` map. `ItemServiceResolver` walks it and instantiates whichever service's predicate matches the item — swapping "which algorithm handles this item" without `if/else` chains.
- **Template Method** — `BaseStructureService` defines the invariant shape of `getData()` (build a `FinalDataDto` from a fixed sequence of getters); each category service (`BedroomItemService`, `KitchenItemService`, …) only fills in the category-specific steps via `ItemServiceInterface`.
- **DTO** — `FinalDataDto` is a `readonly` constructor-promoted object that decouples the internal domain shape from the array/JSON shape returned by the API (`toArray()`).
- **Query Object** — `GetOrdersItemQuery` isolates the one read query (`order->items()->with('product.category')`) the use case needs, keeping Eloquent query-building out of the service layer.
- **Rule Object** — `TotalPriceRule` is a single-responsibility class for the `qty * price + fees` calculation, injected via the container (`app(TotalPriceRule::class)`) rather than hardcoded in each entity.
- **Rich domain entities** — `BedroomItems`, `KitchenItems`, etc. encapsulate their own pricing logic (bulk/seasonal discounts, weekend delivery surcharge, free-delivery threshold) and validate their own invariants (`price > 0`, `quantity > 0`) instead of leaking that logic into services or controllers.

### Extending it

- **New category** (e.g. `Office`): add a case to `CategoriesEnum`, an entity in `Domain/Invoice/Entities/`, a service in `Application/Invoice/Services/Formats/Sale/...` implementing `ItemServiceInterface`, and one predicate line in `FurnitureServiceMapper` (or a sibling mapper for a non-furniture parent category, registered in `CategoryTypeFactory`).
- **New selling type** (e.g. `Rental`): implement a `RentalInvoiceService` mirroring `SaleInvoiceService`, and uncomment/add the `RENTAL` branch in `InvoiceFormatFactory`.

Neither change requires touching the controller, the resolver, or any existing category's code.

---

## 3. Run it with Docker

From inside `project/`:

```bash
cd project

# first time only
cp .env.example .env      # already provided/pre-configured for the containers below
composer install
```

```bash
docker-compose up -d --build
```

This starts three containers (see `project/docker-compose.yml`):

| Service | Image              | Purpose                              | Host port |
|---------|--------------------|---------------------------------------|-----------|
| `nginx` | `nginx:alpine`     | Serves the app, proxies PHP to `app`  | `8080`    |
| `app`   | built from `Dockerfile` (`php:8.4-fpm`) | Runs the Laravel app (php-fpm)        | `9000` (internal) |
| `mysql` | `mysql:8.0.35`     | Database (`ware_house`)               | `3310`    |

Once containers are up, run migrations and seed sample data (products/categories + a demo order):

```bash
docker-compose exec app php artisan migrate --seed
```

---

## 4. API

A single endpoint generates an invoice for an existing order:

```
POST /generate-invoice/{order}
```

**Body**

```json
{
  "selling_type": "sale"
}
```

**Example**

```bash
curl -X POST http://localhost:8080/generate-invoice/1 \
  -H "Content-Type: application/json" \
  -d '{"selling_type": "sale"}'
```

**Response** — an array of one entry per order item, each shaped by `FinalDataDto`:

```json
[
  {
    "item_name": "Bedroom",
    "title": "Oak Bedroom Dresser",
    "code": "PRD-OAK01",
    "price": 899.99,
    "quantity": 2,
    "delivery_fee": 600,
    "total": 2499.98,
    "specialInstructions": "Heavy items - Requires 2-person delivery. Assembly available upon request. deliveryFee:600"
  }
]
```

> `selling_type: "rental"` is defined in the enum/route already but not yet implemented (`InvoiceFormatFactory` throws `InvalidArgumentException` until a `RentalInvoiceService` is registered) — it's the natural next extension point described above.
