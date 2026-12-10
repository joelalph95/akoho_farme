# Modèle de données (MCD / diagramme entité-relation)

À coller dans https://mermaid.live ou à exporter en image pour le rapport.

```mermaid
erDiagram
    FARMS ||--o{ USERS : "emploie"
    FARMS ||--o{ BUILDINGS : "possède"
    FARMS ||--o{ FLOCKS : "élève"
    FARMS ||--o{ INPUTS : "stocke"
    FARMS ||--o{ VACCINATION_PROGRAMS : "définit"
    BUILDINGS ||--o{ FLOCKS : "héberge"
    VACCINATION_PROGRAMS ||--o{ VACCINATION_PROGRAM_STEPS : "contient"
    VACCINATION_PROGRAMS ||--o{ FLOCKS : "appliqué à"
    FLOCKS ||--o{ VACCINATIONS : "calendrier"
    VACCINATION_PROGRAM_STEPS ||--o{ VACCINATIONS : "génère"
    INPUTS ||--o{ STOCK_MOVEMENTS : "mouvements"
    INPUTS ||--o{ VACCINATIONS : "vaccin utilisé"
    FLOCKS ||--o{ STOCK_MOVEMENTS : "consomme"
    FLOCKS ||--o{ ACTIVITIES : "activités"
    FLOCKS ||--o{ MORTALITIES : "pertes"
    FLOCKS ||--o{ PRODUCTIONS : "résultats"
    FLOCKS ||--o{ EXPENSES : "coûts"
    FLOCKS ||--o{ REVENUES : "ventes"
    USERS ||--o{ ACTIVITIES : "réalise"
    USERS ||--o{ STOCK_MOVEMENTS : "enregistre"
    USERS ||--o{ VACCINATIONS : "vaccine"

    FARMS { bigint id PK string name string location int capacity string status }
    USERS { bigint id PK bigint farm_id FK string role string email }
    BUILDINGS { bigint id PK bigint farm_id FK string code int capacity string status }
    FLOCKS { bigint id PK bigint farm_id FK bigint building_id FK string code date start_date int initial_count int current_count decimal mortality_alert_threshold }
    INPUTS { bigint id PK bigint farm_id FK string name string category decimal quantity_available decimal min_threshold }
    STOCK_MOVEMENTS { bigint id PK bigint input_id FK bigint flock_id FK string type decimal quantity_change decimal balance_after }
    VACCINATION_PROGRAMS { bigint id PK bigint farm_id FK string name string validated_by }
    VACCINATION_PROGRAM_STEPS { bigint id PK bigint vaccination_program_id FK int age_days string vaccine_name }
    VACCINATIONS { bigint id PK bigint flock_id FK date due_date date done_at string status }
    ACTIVITIES { bigint id PK bigint flock_id FK string type date performed_at decimal cost }
    MORTALITIES { bigint id PK bigint flock_id FK date date int count }
    PRODUCTIONS { bigint id PK bigint flock_id FK string kind decimal quantity }
    EXPENSES { bigint id PK bigint farm_id FK string category decimal amount }
    REVENUES { bigint id PK bigint farm_id FK string category decimal amount }
```

13 tables métier + `users` + `notifications`. Chaque table métier porte `farm_id` (isolation SaaS).
