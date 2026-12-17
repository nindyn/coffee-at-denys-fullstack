-- Схема бази даних каталогу кав'ярні Coffee at Denys (SQLite)

PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
    id   INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

CREATE TABLE products (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    name        TEXT    NOT NULL,
    category_id INTEGER NOT NULL REFERENCES categories(id),
    price       INTEGER NOT NULL CHECK (price > 0),   -- ціна в гривнях
    volume      TEXT    NOT NULL,
    image       TEXT    NOT NULL,                     -- шлях відносно фронтенду, напр. images/latte.jpg
    description TEXT    NOT NULL
);

CREATE INDEX idx_products_category ON products(category_id);
