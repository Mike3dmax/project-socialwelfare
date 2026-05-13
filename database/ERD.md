# Social Welfare Management System - Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ beneficiaries : "has"
    users ||--o{ notifications : "has"
    users ||--o{ case_management : "assigned as social worker"
    users ||--o{ grievances : "assigned as investigator"
    users ||--o{ applications : "reviewed by"
    users ||--o{ assistance_distributions : "released by"
    users ||--o{ beneficiary_documents : "verified by"
    users ||--o{ sessions : ""

    beneficiaries ||--o{ applications : "submits"
    beneficiaries ||--o{ case_management : "has"
    beneficiaries ||--o{ grievances : "files"
    beneficiaries ||--o{ beneficiary_documents : "has"

    programs ||--o{ applications : "has"
    programs ||--o{ budget_allocations : "allocated in"

    applications ||--o| assistance_distributions : "results in"

    beneficiaries {
        bigint id PK
        bigint user_id FK
        date date_of_birth
        string gender
        string civil_status
        string blood_type
        string phone
        string alternative_contact
        string address_street
        string address_barangay
        string city
        string province
        string zip_code
        string social_pension_id
        string pwd_id
        string philhealth_number
        string national_id
        int household_size
        int dependents_count
        decimal monthly_income
        string income_source
        string occupation
        string beneficiary_category
        text medical_conditions
        string emergency_contact_name
        string emergency_contact_phone
        string emergency_contact_relationship
        enum status
        timestamp verification_date
        bigint verified_by FK
        text deactivation_reason
        timestamp created_at
        timestamp updated_at
    }

    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string remember_token
        enum role
        boolean is_active
        timestamp last_login_at
        timestamp created_at
        timestamp updated_at
    }

    applications {
        bigint id PK
        bigint beneficiary_id FK
        bigint program_id FK
        string application_number UK
        text reason_for_assistance
        text previous_assistance
        text signature
        enum status
        timestamp submitted_date
        bigint reviewed_by FK
        timestamp reviewed_date
        timestamp interview_date
        text interview_notes
        text assessment_notes
        timestamp approved_date
        decimal approved_amount
        text rejection_reason
        text additional_requirements
        timestamp created_at
        timestamp updated_at
    }

    programs {
        bigint id PK
        string name
        text description
        string program_type
        text eligibility_criteria
        enum assistance_type
        decimal max_amount
        decimal total_budget
        decimal remaining_budget
        date start_date
        date end_date
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    assistance_distributions {
        bigint id PK
        bigint application_id FK
        date release_date
        decimal amount
        string distribution_method
        string reference_number
        bigint released_by FK
        string beneficiary_signature_path
        string photo_proof_path
        string receipt_number
        text items_distributed
        text notes
        timestamp created_at
        timestamp updated_at
    }

    case_management {
        bigint id PK
        string case_number UK
        bigint beneficiary_id FK
        string case_type
        enum status
        bigint assigned_social_worker_id FK
        date opening_date
        date closure_date
        enum risk_level
        text intervention_plan
        text case_notes
        string referral_agency
        text outcome
        decimal progress_percentage
        date next_follow_up
        timestamp created_at
        timestamp updated_at
    }

    grievances {
        bigint id PK
        bigint beneficiary_id FK
        string complaint_type
        text description
        string evidence_path
        enum status
        timestamp submitted_date
        bigint assigned_investigator FK
        text investigation_notes
        date resolution_date
        text resolution_action
        timestamp created_at
        timestamp updated_at
    }

    notifications {
        bigint id PK
        bigint user_id FK
        string type
        string title
        text message
        boolean is_read
        string action_url
        timestamp created_at
        timestamp updated_at
    }

    beneficiary_documents {
        bigint id PK
        bigint beneficiary_id FK
        string document_type
        string file_path
        timestamp uploaded_at
        timestamp verified_at
        bigint verified_by FK
        timestamp created_at
        timestamp updated_at
    }

    budget_allocations {
        bigint id PK
        year fiscal_year
        bigint program_id FK
        decimal allocated_amount
        decimal utilized_amount
        decimal remaining_amount
        timestamp created_at
        timestamp updated_at
    }

    settings {
        bigint id PK
        string key UK
        text value
        string description
        timestamp created_at
        timestamp updated_at
    }

    sessions {
        string id PK
        bigint user_id FK
        string ip_address
        text user_agent
        longtext payload
        int last_activity
    }

    password_reset_tokens {
        string email PK
        string token
        timestamp created_at
    }
```
