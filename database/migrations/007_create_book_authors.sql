-- ==========================================================================
-- LibraryManager - 007: Relacao livros x autores (N para N)
-- ==========================================================================

CREATE TABLE book_authors (
    book_id INTEGER NOT NULL,
    author_id INTEGER NOT NULL,
    PRIMARY KEY (book_id, author_id),
    CONSTRAINT fk_book_authors_book FOREIGN KEY (book_id) REFERENCES books (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_book_authors_author FOREIGN KEY (author_id) REFERENCES authors (id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

-- No PostgreSQL colunas de FK nao sao indexadas automaticamente.
CREATE INDEX idx_book_authors_author ON book_authors (author_id);
