<?php
/*
 * Scrolling "Admissions closing" bar at the very top of every page (included from header-new.php).
 * Same idea as announcementUpdate.php in the main project, but no close button.
 *
 * Last date: set from /banner-admin on the main site (saved in Cloudflare R2, read by banner-lib.php).
 * banner-lib.php exists only in the main project, so here (new design) the fallback date below is shown.
 * After the new design moves into main, the admin date is picked up with no code change.
 * Keep this fallback the same as $mitsdeAnnouncementDate in main's announcementUpdate.php.
 */
$annBarDate = '28th October 2026';
if (is_file(__DIR__ . '/banner-lib.php')) {
    require_once __DIR__ . '/banner-lib.php';
    $annBarDate = announcement_date($annBarDate);
}
$annBarMsg = 'Last Day Left! Apply before <strong class="ann-date">' . htmlspecialchars($annBarDate) . '</strong>'
           . ' to enroll in the final batch. Call now: <a href="tel:+919112207207" class="ann-call">9112-207-207</a>';
?>
<div class="ann-bar" role="region" aria-label="Admissions announcement">
    <div class="ann-viewport">
        <div class="ann-track">
            <?php for ($annG = 0; $annG < 2; $annG++): // two identical halves: the track scrolls by -50% and loops
                // the copy is for looks only: hidden from screen readers, its links out of the Tab order
                $annM = $annG ? str_replace('<a ', '<a tabindex="-1" ', $annBarMsg) : $annBarMsg; ?>
            <div class="ann-group"<?php if ($annG) echo ' aria-hidden="true"'; ?>>
                <span class="ann-item"><?= $annM ?></span>
                <span class="ann-item"><?= $annM ?></span>
                <span class="ann-item"><?= $annM ?></span>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</div>
