-- WARNING: running this again drops every table and DELETES ALL DATA.

DROP TABLE IF EXISTS entry_nutrients;
DROP TABLE IF EXISTS entries;
DROP TABLE IF EXISTS nutrients;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(30)  NOT NULL UNIQUE,
    email         VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE nutrients (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    code        VARCHAR(30)   NOT NULL UNIQUE,
    name        VARCHAR(50)   NOT NULL,
    unit        VARCHAR(10)   NOT NULL,
    daily_value DECIMAL(10,2) NOT NULL,
    kind        ENUM('limit','goal','none') NOT NULL
);

CREATE TABLE entries (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT          NOT NULL,
    eaten_on      DATE         NOT NULL,
    servings      DECIMAL(5,2) NOT NULL,          -- app allows 0 < servings <= 20
    barcode       VARCHAR(14)  NULL,              -- NULL when entered manually
    name          VARCHAR(255) NOT NULL,
    brand         VARCHAR(255) NOT NULL DEFAULT '',
    serving_label VARCHAR(50)  NOT NULL,          -- e.g. '1 bar (43 g)'
    source        ENUM('openfoodfacts','manual') NOT NULL,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_day (user_id, eaten_on),
    CONSTRAINT fk_entries_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE entry_nutrients (
    entry_id    INT           NOT NULL,
    nutrient_id INT           NOT NULL,
    amount      DECIMAL(10,3) NOT NULL,           -- in the nutrient's unit
    PRIMARY KEY (entry_id, nutrient_id),
    CONSTRAINT fk_en_entry    FOREIGN KEY (entry_id)    REFERENCES entries (id) ON DELETE CASCADE,
    CONSTRAINT fk_en_nutrient FOREIGN KEY (nutrient_id) REFERENCES nutrients (id)
);

-- FDA Daily Values for adults and children 4+ (21 CFR 101.9).
INSERT INTO nutrients (code, name, unit, daily_value, kind) VALUES
    ('total_fat',     'Total fat',          'g',   78,   'limit'),
    ('saturated_fat', 'Saturated fat',      'g',   20,   'limit'),
    ('cholesterol',   'Cholesterol',        'mg',  300,  'limit'),
    ('sodium',        'Sodium',             'mg',  2300, 'limit'),
    ('total_carbs',   'Total carbohydrate', 'g',   275,  'none'),
    ('fiber',         'Dietary fiber',      'g',   28,   'goal'),
    ('added_sugars',  'Added sugars',       'g',   50,   'limit'),
    ('protein',       'Protein',            'g',   50,   'goal'),
    ('vitamin_d',     'Vitamin D',          'mcg', 20,   'goal'),
    ('calcium',       'Calcium',            'mg',  1300, 'goal'),
    ('iron',          'Iron',               'mg',  18,   'goal'),
    ('potassium',     'Potassium',          'mg',  4700, 'goal');