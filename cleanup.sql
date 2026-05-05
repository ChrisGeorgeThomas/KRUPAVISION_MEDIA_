-- Delete the second batch of duplicates (IDs 295-300)
DELETE FROM wp_posts WHERE ID IN (295, 296, 297, 298, 299, 300);
DELETE FROM wp_postmeta WHERE post_id IN (295, 296, 297, 298, 299, 300);
