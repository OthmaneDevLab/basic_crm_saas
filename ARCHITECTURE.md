=========== Architecture Overview ===========

===========>  Backend
---> Laravel (API only)
---> RESTful APIs
---> Sanctum Authentication

===========> Database
---> MySQL
---> Single DB multitenant via company_id

===========> MultiTenancy
---> Each table contains company_id
---> Global scopes for isolation

===========> Versioning
---> API versioned under /api/v1
