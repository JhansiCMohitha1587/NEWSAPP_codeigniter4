-- Run this once in the dailynews database to remove old article image references.
UPDATE articles SET image = NULL;
