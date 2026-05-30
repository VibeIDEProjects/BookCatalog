<?php

declare(strict_types=1);

namespace common\models;

use common\models\query\BookQuery;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "book".
 *
 * @property int $id
 * @property string $title
 * @property int|null $year
 * @property string|null $description
 * @property string|null $isbn
 * @property string|null $cover_image
 * @property float|null $rating
 * @property int $created_at
 * @property int $updated_at
 *
 * @property BookAuthor[] $bookAuthors
 * @property Author[] $authors
 */
class Book extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%book}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['title'], 'required'],
            [['year'], 'integer'],
            [['rating'], 'number', 'min' => 0, 'max' => 5],
            [['description'], 'string'],
            [['title', 'isbn', 'cover_image'], 'string', 'max' => 255],
            [['title'], 'unique'],
            [['isbn'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'year' => 'Year',
            'description' => 'Description',
            'isbn' => 'ISBN',
            'cover_image' => 'Cover Image',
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
        return $this->hasMany(BookAuthor::class, ['book_id' => 'id']);
    }

    /**
     * Gets query for [[Authors]].
     *
     * @return ActiveQuery|AuthorQuery
     */
    public function getAuthors(): AuthorQuery|ActiveQuery
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->via('bookAuthors');
    }

    /**
     * {@inheritdoc}
     * @return BookQuery the active query used by this AR class.
     */
    public static function find(): BookQuery
    {
        return new BookQuery(get_called_class());
    }

    /**
     * Get authors as comma-separated string
     */
    public function getAuthorsString(): string
    {
        $authors = $this->authors;
        if (empty($authors)) {
            return '';
        }
        return implode(', ', array_map(fn($a) => $a->name, $authors));
    }

    /**
     * Get author IDs for this book
     */
    public function getAuthorIds(): array
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->via('bookAuthors')
            ->select('id')
            ->column();
    }
}
