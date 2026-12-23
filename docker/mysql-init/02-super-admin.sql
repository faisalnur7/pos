-- Super admin user (role_id 1 = Admin). Login also requires selecting the matching warehouse (id 1 = "bta").
USE `bhkbbmtaru_db`;
INSERT INTO `users` (`name`, `email`, `password`, `remember_token`, `phone`, `company_name`, `role_id`, `biller_id`, `warehouse_id`, `is_active`, `is_deleted`, `created_at`, `updated_at`)
VALUES ('superadmin', 'admin@abc.com', '$2y$10$fdf0/RdzbHK7x39p8QTimOL4481W1KGcMm3g471YhvU.Z5QZMzfjy', NULL, '00000000000', 'Bismillah Tiles Agency', 1, NULL, 1, 1, 0, NOW(), NOW());
