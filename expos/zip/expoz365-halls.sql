USE `worlds`;

-- Run this ALTER once. If the column already exists, start with UPDATE.
ALTER TABLE `worlds`
    ADD COLUMN industry SMALLINT UNSIGNED DEFAULT NULL;

-- Seed the six demo halls using the original homepage destinations.
-- 1 Food and Beverage, 2 Real Estate, 3 Business Franchises
-- 4 Home Furnishings, 5 Hospitality, 6 Electric Vehicles
UPDATE `worlds`
SET industry = id
WHERE id IN (1, 2, 3, 4, 5, 6)
  AND world_type = 'hall'
  AND industry IS NULL;

SELECT id AS hall_id, slug, title, active, industry
FROM `worlds`
WHERE id IN (1, 2, 3, 4, 5, 6) AND world_type = 'hall'
ORDER BY id;
