# ERP System Architecture

This document outlines the architectural principles and structure of our ERP system, built using a **Modular Monolith** with **Domain-Driven Design (DDD)** and **CQRS (Command Query Responsibility Segregation)**.

## Core Principles

### 1. Modular Monolith
- The application is organized into self-contained **Domains** (Bounded Contexts) within `app/Domains/`.
- Each Domain represents a mini-application with its own logic, models, and boundaries.
- **Strict Isolation**: Domains cannot directly access each other's internal logic. Communication occurs via **Events** or **Shared Contracts**.

### 2. CQRS Implementation
- **Commands**: Handle state-changing operations (CREATE, UPDATE, DELETE). They encapsulate business logic, validation, and event dispatching.
- **Queries**: Handle read operations, optimized for performance with read models, caching, or denormalized data.
- **Actions**: Reusable business logic invoked by Commands or other Actions within the same Domain.

### 3. Layered Architecture per Domain
Each Domain follows this consistent structure:
- `Controllers/`: Thin HTTP controllers that parse requests, call Commands/Queries, and return responses.
- `Commands/` & `Queries/`: Core CQRS classes.
- `Actions/`: Reusable business logic.
- `DTOs/`: Strongly-typed data transfer objects.
- `Repositories/`: Abstract database access; only layer touching Eloquent.
- `Models/`: Eloquent models with relationships (no business logic).
- `Events/` & `Listeners/`: For domain events and cross-domain communication.
- `Exceptions/`: Domain-specific exceptions.
- `Resources/`: API Resources for JSON responses.
- `Policies/`: Authorization logic.
- `Services/`: Additional domain services.

### 4. Shared Components
- `app/Shared/`: Contains generic, cross-domain code.
  - `Contracts/`: Interfaces for domain communication (e.g., IDomainEvent, ICommandBus).
  - `Infrastructure/`: Base classes (BaseCommand, BaseRepository, etc.).

## Folder Structure

```
backend/
├── app/
│   ├── Domains/
│   │   ├── Sales/
│   │   │   ├── Controllers/
│   │   │   ├── Commands/
│   │   │   ├── Queries/
│   │   │   ├── Actions/
│   │   │   ├── DTOs/
│   │   │   ├── Repositories/
│   │   │   ├── Models/
│   │   │   ├── Events/
│   │   │   ├── Listeners/
│   │   │   ├── Exceptions/
│   │   │   ├── Resources/
│   │   │   ├── Policies/
│   │   │   └── Services/
│   │   ├── Inventory/
│   │   │   └── [same structure]
│   │   ├── Accounting/
│   │   ├── Purchasing/
│   │   ├── HumanResources/
│   │   └── Finance/
│   └── Shared/
│       ├── Contracts/
│       │   ├── IDomainEvent.php
│       │   ├── IEventDispatcher.php
│       │   ├── ICommandBus.php
│       │   └── IQueryBus.php
│       └── Infrastructure/
│           ├── BaseCommand.php
│           ├── BaseQuery.php
│           ├── BaseAction.php
│           └── BaseRepository.php
├── routes/
│   ├── domains/
│   │   ├── sales.php
│   │   ├── inventory.php
│   │   ├── accounting.php
│   │   ├── purchasing.php
│   │   ├── humanresources.php
│   │   └── finance.php
│   └── api.php
└── [other Laravel files]
```

## How to Add a New Feature

1. **Identify the Domain**: Determine which domain the feature belongs to (or create a new one if needed).
2. **Follow the Vertical Slice**: Implement across all layers:
   - Route in `routes/domains/{domain}.php`
   - Controller in `Domains/{Domain}/Controllers/`
   - Command/Action in `Domains/{Domain}/Commands/Actions/`
   - DTO in `Domains/{Domain}/DTOs/`
   - Repository in `Domains/{Domain}/Repositories/`
   - Model in `Domains/{Domain}/Models/`
   - Event/Listener if needed
   - Resource in `Domains/{Domain}/Resources/`
   - Policy if authorization required
3. **Cross-Domain Communication**: Use Events dispatched to Shared Contracts.
4. **Testing**: Write feature tests for each vertical slice.

## Best Practices

- **Isolation**: Never import classes from other domains directly.
- **CQRS Separation**: Commands don't return data; Queries don't change state.
- **DTOs**: Use for all data transfer to ensure type safety.
- **Events**: Use for side effects and domain communication.
- **Base Classes**: Extend from Shared/Infrastructure for consistency.
- **Scalability**: This structure supports easy extraction to microservices if needed.

## Expanding the System

- **New Domains**: Create a new folder in `app/Domains/` with the layered structure, add routes, and integrate via Events.
- **Shared Logic**: Add to `app/Shared/` only if truly generic.
- **Performance**: Use read models and caching in Queries for complex reports.

This architecture ensures maintainability, scalability, and longevity for the ERP system.