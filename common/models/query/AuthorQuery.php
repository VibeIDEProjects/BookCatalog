<?php

declare(strict_types=1);

namespace common\models\query;

use common\models\Author;
use yii\db\ActiveQuery;

/**
 * This is the active query class for [[Author]].
 *
 * @see Author
 */
class AuthorQuery extends ActiveQuery
{
    /**
     * Order by name
     */
    public function orderByName(): self
    {
        return $this->orderBy(['name' => SORT_ASC]);
    }

    /**
     * Order by books count (most prolific first)
     */
    public function orderByBooksCount(): self
    {
        return $this->select(['author.*', 'COUNT(book_author.id) as booksCount'])
            ->joinWith('bookAuthors')
            ->groupBy('author.id')
            ->orderBy(['booksCount' => SORT_DESC]);
    }

    /**
     * Filter by book ID
     */
    public function byBook(int $bookId): self
    {
        return $this->joinWith('bookAuthors')
            ->andWhere(['book_author.book_id' => $bookId]);
    }
}
