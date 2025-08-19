-- contactsテーブルを作成
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    name_kana VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    gender TINYINT(1) NOT NULL COMMENT '1:男性, 2:女性',
    postal_code1 VARCHAR(3) NOT NULL,
    postal_code2 VARCHAR(4) NOT NULL,
    prefecture VARCHAR(10) NOT NULL,
    city VARCHAR(50) NOT NULL,
    address VARCHAR(100) NOT NULL,
    building VARCHAR(100),
    inquiry TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- sourcesテーブルを作成
CREATE TABLE IF NOT EXISTS sources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contact_id INT NOT NULL,
    source VARCHAR(100) NOT NULL,
    FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE
);
