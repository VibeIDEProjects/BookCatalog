<?php

declare(strict_types=1);

namespace common\models\query;

use common\models\Book;
use yii\db\ActiveQuery;

/**
 * This is the active query class for [[Book]].
 *
 * @see Book
 */
class BookQuery extends ActiveQuery
{
    /**
     * Order by title
     */
    public function orderByTitle(): self
    {
        return $this->orderBy(['title' => SORT_ASC]);
    }

    /**
     * Order by year (newest first)
     */
    public function orderByYear(): self
    {
        return $this->orderBy(['year' => SORT_DESC]);
    }

    /**
     * Filter by author ID
     */
    public function byAuthor(int $authorId): self
    {
        return $this->joinWith('bookAuthors')
            ->andWhere(['book_author.author_id' => $authorId]);
    }
}
