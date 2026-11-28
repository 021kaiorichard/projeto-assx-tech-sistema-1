-- ==========================================================================
-- LibraryManager - 000: Funcao auxiliar para manter updated_at atualizado
-- (equivalente ao ON UPDATE CURRENT_TIMESTAMP)
-- ==========================================================================

CREATE OR REPLACE FUNCTION set_updated_at()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = now();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;
