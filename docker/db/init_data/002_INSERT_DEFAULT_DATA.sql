-- contactsテーブルにダミーデータを挿入
INSERT INTO contacts (
    name, 
    name_kana, 
    email, 
    gender, 
    postal_code1, 
    postal_code2, 
    prefecture, 
    city, 
    address, 
    building, 
    inquiry
) VALUES 
(
    '田中太郎',
    'タナカタロウ',
    'tanaka.taro@example.com',
    1,
    '100',
    '0001',
    '東京都',
    '千代田区',
    '千代田1-1-1',
    'サンプルビル101号室',
    '商品について詳しく知りたいです。価格や配送についても教えてください。'
),
(
    '佐藤花子',
    'サトウハナコ',
    'sato.hanako@example.com',
    2,
    '530',
    '0001',
    '大阪府',
    '大阪市北区',
    '梅田1-1-1',
    '大阪タワー202号室',
    'サービスについて質問があります。営業時間や対応可能な地域について教えてください。'
);

-- sourcesテーブルにダミーデータを挿入
INSERT INTO sources (contact_id, source) VALUES 
(1, 'Web'),
(1, '新聞'),
(2, '友達から聞いて'),
(2, 'Web');
