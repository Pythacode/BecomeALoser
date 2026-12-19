-- migrations/002_sync_prod.sql

ALTER TABLE `users`
  MODIFY `password` text DEFAULT NULL,
  MODIFY `confirm` tinyint(1) NOT NULL DEFAULT 1;
