<?php

use yii\db\Migration;

/**
 * Seed data migration
 */
class m250525_120003_seed_data extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn("{{%book}}", "rating", $this->decimal(3,2)->defaultValue(null));
        
        $this->insert("{{%author}}", ["name" => "Лев Толстой", "slug" => "lev-tolstoy", "biography" => "Writer", "created_at" => time(), "updated_at" => time()]);
        $a1 = Yii::$app->db->lastInsertID;
        $this->insert("{{%author}}", ["name" => "Фёдор Достоевский", "slug" => "fedor-dostoevsky", "biography" => "Writer", "created_at" => time(), "updated_at" => time()]);
        $a2 = Yii::$app->db->lastInsertID;
        
        $c = "https://covers.openlibrary.org/b/id/8225261-M.jpg";
        
        $this->insert("{{%book}}", ["title" => "Война и мир", "year" => 1869, "description" => "Epic novel", "isbn" => "001", "rating" => 4.9, "cover_image" => $c, "created_at" => time(), "updated_at" => time()]);
        $this->insert("{{%book_author}}", ["book_id" => Yii::$app->db->lastInsertID, "author_id" => $a1]);
        
        $this->insert("{{%book}}", ["title" => "Анна Каренина", "year" => 1877, "description" => "Novel", "isbn" => "002", "rating" => 4.8, "cover_image" => $c, "created_at" => time(), "updated_at" => time()]);
        $this->insert("{{%book_author}}", ["book_id" => Yii::$app->db->lastInsertID, "author_id" => $a1]);
        
        $this->insert("{{%book}}", ["title" => "Преступление и наказание", "year" => 1866, "description" => "Psychological novel", "isbn" => "003", "rating" => 4.9, "cover_image" => $c, "created_at" => time(), "updated_at" => time()]);
        $this->insert("{{%book_author}}", ["book_id" => Yii::$app->db->lastInsertID, "author_id" => $a2]);
        
        echo "Done: 2 authors, 3 books\n";
    }
    
    public function safeDown(): void
    {
        $this->execute("SET FOREIGN_KEY_CHECKS=0");
        $this->truncateTable("{{%book_author}}");
        $this->truncateTable("{{%book}}");
        $this->truncateTable("{{%author}}");
        $this->execute("SET FOREIGN_KEY_CHECKS=1");
    }
}
