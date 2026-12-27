CREATE TABLE IF NOT EXISTS users_pg (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

INSERT INTO users_pg (name) VALUES
    ('Nikita (from Postgres)'),
    ('Ivan (from Postgres)'),
    ('Dima (from Postgres)');
