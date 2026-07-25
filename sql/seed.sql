USE sysarch_db;

-- Test users (password for all: Hrm@2026!)
-- Generated with password_hash('Hrm@2026!', PASSWORD_BCRYPT)
INSERT INTO users (username, email, password_hash, password_changed_at) VALUES
('admin', 'admin@sysarch.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW()),
('jdelacruz', 'jdelacruz@sysarch.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW()),
('mreyes', 'mreyes@sysarch.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW())
ON DUPLICATE KEY UPDATE username = VALUES(username);
