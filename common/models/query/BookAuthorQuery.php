<?php

declare(strict_types=1);

namespace common\models\query;

use common\models\BookAuthor;
use yii\db\ActiveQuery;

/**
 * This is the active query class for [[BookAuthor]].
 *
 * @see BookAuthor
 */
class BookAuthorQuery extends ActiveQuery
{
    /**
     * Filter by book ID
     */
    public function byBook(int $bookId): self
    {
        return $this->andWhere(['book_id' => $bookId]);
    }

    /**
     * Filter by author ID
     */
    public function byAuthor(int $authorId): self
    {
        return $this->andWhere(['author_id' => $authorId]);
    }
}
