<?php

declare(strict_types=1);

namespace common\models;

use common\models\query\AuthorQuery;
use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "author".
 *
 * @property int $id
 * @property string $name
 * @property string|null $slug
 * @property string|null $biography
 * @property string|null $photo
 * @property int $created_at
 * @property int $updated_at
 *
 * @property BookAuthor[] $bookAuthors
 * @property Book[] $books
 */
class Author extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%author}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['name'], 'required'],
            [['biography'], 'string'],
            [['name', 'slug', 'photo'], 'string', 'max' => 255],
            [['name'], 'unique'],
            [['slug'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'slug' => 'Slug',
            'biography' => 'Biography',
            'photo' => 'Photo',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[BookAuthors]].
     *
     * @return ActiveQuery|BookAuthorQuery
     */
    public function getBookAuthors(): BookAuthorQuery|ActiveQuery
    {
        return $this->hasMany(BookAuthor::class, ['author_id' => 'id']);
    }

    /**
     * Gets query for [[Books]].
     *
     * @return ActiveQuery|BookQuery
     */
    public function getBooks(): BookQuery|ActiveQuery
    {
        return $this->hasMany(Book::class, ['id' => 'book_id'])
            ->via('bookAuthors');
    }

    /**
     * {@inheritdoc}
     * @return AuthorQuery the active query used by this AR class.
     */
    public static function find(): AuthorQuery
    {
        return new AuthorQuery(get_called_class());
    }

    /**
     * @var int|null cached books count to avoid repeated DB queries.
     * Set via setBooksCount() when populated from queries like orderByBooksCount().
     */
    private ?int $_booksCount = null;

    /**
     * Setter for booksCount computed column.
     * Called by Yii2 populateRecord when the query includes 'booksCount' alias.
     */
    public function setBooksCount(int $count): void
    {
        $this->_booksCount = $count;
    }

    /**
     * Get books count for this author.
     * When loaded via AuthorQuery::orderByBooksCount(), booksCount is pre-populated.
     */
    public function getBooksCount(): int
    {
        if ($this->_booksCount !== null) {
            return $this->_booksCount;
        }

        $this->_booksCount = (int) $this->getBooks()->count();
        return $this->_booksCount;
    }
}
