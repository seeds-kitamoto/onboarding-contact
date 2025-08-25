<?php
/**
 * お問い合わせモデル
 */

class Contact
{
    private PDO $pdo;
    
    public function __construct()
    {
        require_once __DIR__ . '/../private/database.php';
        $this->pdo = getPDO();
    }
    
    /**
     * 問い合わせデータを保存
     * 
     * @param array $data 問い合わせデータ
     * @return int 保存されたレコードのID
     */
    public function save(array $data): int
    {
        try {
            $this->pdo->beginTransaction();
            
            // contactsテーブルに保存
            $sql = "
            INSERT INTO contacts (
                name, name_kana, email, gender, 
                postal_code1, postal_code2, prefecture, city, address, building,
                inquiry
            ) VALUES (
                :name, :name_kana, :email, :gender,
                :postal_code1, :postal_code2, :prefecture, :city, :address, :building,
                :inquiry
            )
            ";
            
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindValue(':name', $data['name'], PDO::PARAM_STR);
            $stmt->bindValue(':name_kana', $data['name_kana'], PDO::PARAM_STR);
            $stmt->bindValue(':email', $data['email'], PDO::PARAM_STR);
            $stmt->bindValue(':gender', $data['gender'], PDO::PARAM_STR);
            $stmt->bindValue(':postal_code1', $data['postal_code1'], PDO::PARAM_STR);
            $stmt->bindValue(':postal_code2', $data['postal_code2'], PDO::PARAM_STR);
            $stmt->bindValue(':prefecture', $data['prefecture'], PDO::PARAM_STR);
            $stmt->bindValue(':city', $data['city'], PDO::PARAM_STR);
            $stmt->bindValue(':address', $data['address'], PDO::PARAM_STR);
            $stmt->bindValue(':building', $data['building'] ?? '', PDO::PARAM_STR);
            $stmt->bindValue(':inquiry', $data['inquiry'], PDO::PARAM_STR);
            
            $stmt->execute();
            
            $contactId = (int) $this->pdo->lastInsertId();
            
            // sourcesテーブルに保存
            if (!empty($data['source'])) {
                $sourceSql = "INSERT INTO sources (contact_id, source) VALUES (:contact_id, :source)";
                $sourceStmt = $this->pdo->prepare($sourceSql);
                
                foreach ($data['source'] as $source) {
                    $sourceStmt->bindValue(':contact_id', $contactId, PDO::PARAM_INT);
                    $sourceStmt->bindValue(':source', $source, PDO::PARAM_STR);
                    $sourceStmt->execute();
                }
            }
            
            $this->pdo->commit();
            return $contactId;
            
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log('Inquiry save failed: ' . $e->getMessage());
            throw new Exception('問い合わせデータの保存に失敗しました。');
        }
    }
    
    /**
     * 問い合わせデータを取得
     * 
     * @param int $id 問い合わせID
     * @return array|null
     */
    public function findById(int $id): ?array
    {
        try {
            $sql = "
            SELECT c.*, GROUP_CONCAT(s.source) as sources
            FROM contacts c
            LEFT JOIN sources s ON c.id = s.contact_id
            WHERE c.id = :id
            GROUP BY c.id
            ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            $result = $stmt->fetch();
            if ($result) {
                $result['source'] = $result['sources'] ? explode(',', $result['sources']) : [];
                unset($result['sources']);
            }
            
            return $result ?: null;
            
        } catch (PDOException $e) {
            error_log('Inquiry find failed: ' . $e->getMessage());
            throw new Exception('問い合わせデータの取得に失敗しました。');
        }
    }
    
    /**
     * すべての問い合わせデータを取得
     * 
     * @return array
     */
    public function findAll(): array
    {
        try {
            $sql = "
            SELECT c.*, GROUP_CONCAT(s.source ORDER BY s.source) as sources
            FROM contacts c
            LEFT JOIN sources s ON c.id = s.contact_id
            GROUP BY c.id
            ORDER BY c.id DESC
            ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            
            $results = $stmt->fetchAll();
            foreach ($results as &$result) {
                $result['source'] = $result['sources'] ? explode(',', $result['sources']) : [];
                unset($result['sources']);
            }
            
            return $results;
            
        } catch (PDOException $e) {
            error_log('Inquiry findAll failed: ' . $e->getMessage());
            throw new Exception('問い合わせデータの取得に失敗しました。');
        }
    }
} 