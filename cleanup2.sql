-- Keep ONLY the canonical 7 videos (IDs 288-294), delete everything else
DELETE FROM wp_postmeta WHERE post_id NOT IN (288, 289, 290, 291, 292, 293, 294);
DELETE FROM wp_posts WHERE post_type='aiovg_videos' AND ID NOT IN (288, 289, 290, 291, 292, 293, 294);
