-- ==========================================================================
-- LibraryManager - 013: Seed inicial de perfis e usuarios (Fase 2)
-- ==========================================================================

INSERT INTO roles (name, description) VALUES
    ('admin', 'Acesso total ao sistema, incluindo usuarios e configuracoes'),
    ('librarian', 'Gestao do acervo, leitores, emprestimos e relatorios');

INSERT INTO users (role_id, name, email, password, is_active)
SELECT r.id, 'Administrador', 'admin@library.local',
       '$2y$10$sHXHNEvzL95oNQpnHsYSsu9EmxHTcHMWgKWO8enhb6XJU9qjbcZuu',
       TRUE
FROM roles r WHERE r.name = 'admin';

INSERT INTO users (role_id, name, email, password, is_active)
SELECT r.id, 'Bibliotecaria', 'bibliotecario@library.local',
       '$2y$10$gVLCnb6ujrXlz9W7yo7W7eVMuHYELkflfAPlpwzVh0LcmkbxfT66e',
       TRUE
FROM roles r WHERE r.name = 'librarian';
