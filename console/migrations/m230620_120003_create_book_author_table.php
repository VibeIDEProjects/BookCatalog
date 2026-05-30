<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Class m230620_120003_create_book_author_table
 */
class m230620_120003_create_book_author_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable('{{%book_author}}', [
            'id' => $this->primaryKey(),
            'book_id' => $this->integer()->notNull(),
            'author_id' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-book_author-book',
            '{{%book_author}}',
            'book_id',
            '{{%book}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-book_author-author',
            '{{%book_author}}',
            'author_id',
            '{{%author}}',
            'id',
            'CASCADE'
        );

        $this->createIndex('idx-book_author-book_id', '{{%book_author}}', 'book_id');
        $this->createIndex('idx-book_author-author_id', '{{%book_author}}', 'author_id');
        $this->createIndex('idx-book_author-unique', '{{%book_author}}', ['book_id', 'author_id'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropForeignKey('fk-book_author-author', '{{%book_author}}');
        $this->dropForeignKey('fk-book_author-book', '{{%book_author}}');
        $this->dropTable('{{%book_author}}');
    }
}
