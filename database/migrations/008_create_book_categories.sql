-- ==========================================================================
-- LibraryManager - 008: Relacao livros x categorias (N para N)
-- ==========================================================================

CREATE TABLE book_categories (
    book_id INTEGER NOT NULL,
    category_id INTEGER NOT NULL,
    PRIMARY KEY (book_id, category_id),
    CONSTRAINT fk_book_categories_book FOREIGN KEY (book_id) REFERENCES books (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_book_categories_category FOREIGN KEY (category_id) REFERENCES categories (id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

-- No PostgreSQL colunas de FK nao sao indexadas automaticamente.
CREATE INDEX idx_book_categories_category ON book_categories (category_id);
