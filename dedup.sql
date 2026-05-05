-- Keep only the highest-ID post per vimeo URL, delete all others
DELETE p FROM wp_posts p
INNER JOIN wp_postmeta pm ON p.ID = pm.post_id
WHERE p.post_type = 'aiovg_videos'
AND pm.meta_key = 'vimeo'
AND p.ID NOT IN (
    SELECT max_id FROM (
        SELECT MAX(p2.ID) as max_id
        FROM wp_posts p2
        INNER JOIN wp_postmeta pm2 ON p2.ID = pm2.post_id
        WHERE p2.post_type = 'aiovg_videos'
        AND pm2.meta_key = 'vimeo'
        GROUP BY pm2.meta_value
    ) AS keepers
);

-- Also clean up orphaned post meta
DELETE FROM wp_postmeta WHERE post_id NOT IN (SELECT ID FROM wp_posts);
